<?php

namespace Semeton\Kit\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Pembersih HTML dengan daftar izin, untuk konten dari pengguna atau editor.
 * Keluaran disusun ulang dari nol: hanya tag di TAGS, atribut di ATTRIBUTES, dan teks yang di-escape.
 */
class Html
{
    private const TAGS = [
        'p', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'a', 'ul', 'ol', 'li',
        'blockquote', 'pre', 'code', 'img', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
    ];

    private const ATTRIBUTES = ['a' => ['href'], 'img' => ['src', 'alt'], 'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan']];

    /** Dibuang beserta isinya. Tag lain yang tidak diizinkan hanya dibuka bungkusnya. */
    private const DROP = [
        'script', 'style', 'title', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'noscript', 'noembed', 'noframes', 'template',
        'textarea', 'select', 'button', 'svg', 'math', 'xmp', 'plaintext',
    ];

    private const VOID = ['br', 'hr', 'img'];

    private const MAX_DEPTH = 100;

    public static function clean(?string $html): string
    {
        $html = str_replace("\0", '', (string) $html);
        if (trim($html) === '') {
            return '';
        }

        $doc = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.mb_scrub($html, 'UTF-8').'</body></html>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return trim(self::children($doc, 0));
    }

    /** Teks polos, misalnya untuk ringkasan atau validasi panjang isi. */
    public static function text(?string $html): string
    {
        $text = strip_tags(preg_replace('/<(?:br|\/(?:p|li|h[1-6]|blockquote|pre|tr))\b[^>]*>/i', '$0 ', self::clean($html)));

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    private static function children(DOMNode $node, int $depth): string
    {
        $out = '';
        if ($depth <= self::MAX_DEPTH) {
            foreach ($node->childNodes as $child) {
                $out .= self::node($child, $depth + 1);
            }
        }

        return $out;
    }

    private static function node(DOMNode $node, int $depth): string
    {
        if ($node instanceof DOMText) {
            return self::escape($node->data);
        }
        if (! $node instanceof DOMElement) {
            return '';
        }

        $tag = strtolower($node->nodeName);
        if (in_array($tag, self::DROP, true)) {
            return '';
        }
        $inner = self::children($node, $depth);
        if (! in_array($tag, self::TAGS, true)) {
            return $inner;
        }

        $attributes = '';
        foreach (self::ATTRIBUTES[$tag] ?? [] as $name) {
            $value = $node->getAttribute($name);
            if ($name === 'href' || $name === 'src') {
                $value = self::url($value, $name === 'src' ? ['http', 'https'] : ['http', 'https', 'mailto', 'tel']);
            } elseif ($name !== 'alt' && ! preg_match('/^[1-9]\d{0,2}$/', $value)) {
                $value = '';
            }
            if ($value !== '') {
                $attributes .= " {$name}=\"".self::escape($value).'"';
            }
        }
        if ($attributes === '' && $tag === 'a') {
            return $inner;
        }
        if ($tag === 'img' && ! str_contains($attributes, ' src=')) {
            return '';
        }

        return in_array($tag, self::VOID, true) ? "<{$tag}{$attributes}>" : "<{$tag}{$attributes}>{$inner}</{$tag}>";
    }

    private static function url(string $url, array $schemes): string
    {
        // Browser mengabaikan karakter kontrol dan spasi di dalam skema ("java\nscript:").
        $url = preg_replace('/[\x00-\x20\x7f]+/', '', $url);
        if (preg_match('/^([^\/?#]*?):/', $url, $m)) {
            return in_array(strtolower($m[1]), $schemes, true) ? $url : '';
        }

        return $url;
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
