{{--
  Editor teks ringan (tanpa dependency). Nilainya HTML: bersihkan di server dengan Semeton\Kit\Support\Html::clean().
  toolbar: bold italic underline strike h2 h3 ul ol quote link clear undo redo; "|" = pemisah.
--}}
@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'required' => false,
    'value' => null, 'placeholder' => null, 'minHeight' => '10rem', 'maxHeight' => '32rem',
    'toolbar' => ['bold', 'italic', 'underline', 'strike', '|', 'h2', 'h3', '|', 'ul', 'ol', 'quote', '|', 'link', 'clear', '|', 'undo', 'redo'],
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $off = (bool) ($attributes->get('disabled') || $attributes->get('readonly'));
    $tools = [
        'bold' => ['Tebal', 'bold'], 'italic' => ['Miring', 'italic'], 'underline' => ['Garis bawah', 'underline'], 'strike' => ['Coret', 'strikethrough'],
        'h2' => ['Judul', null], 'h3' => ['Subjudul', null], 'ul' => ['Daftar', 'list'], 'ol' => ['Daftar bernomor', 'list-ordered'], 'quote' => ['Kutipan', 'quote'],
        'link' => ['Tautan', 'link'], 'clear' => ['Hapus format', 'eraser'], 'undo' => ['Urungkan', 'undo'], 'redo' => ['Ulangi', 'redo'],
    ];
    $first = true;
@endphp
<x-sk::field :label="$label" :for="$f->id" :hint="$hint" :error="$f->error" :required="$required" :class="$attributes->get('class')">
    <div wire:ignore x-data="skEditor" @class(['sk-editor', 'is-disabled' => $off])>
        <div class="sk-editor-bar" role="toolbar" aria-label="Format teks" x-on:keydown="toolbarKey($event)">
            @foreach ($toolbar as $tool)
                @if ($tool === '|')
                    <span class="sk-editor-sep"></span>
                @elseif (isset($tools[$tool]))
                    <button type="button" class="sk-editor-btn" title="{{ $tools[$tool][0] }}" aria-label="{{ $tools[$tool][0] }}" tabindex="{{ $first ? 0 : -1 }}" @disabled($off)
                        @if(! in_array($tool, ['clear', 'undo', 'redo'], true)) x-bind:aria-pressed="!!active.{{ $tool }}" @endif
                        x-on:mousedown.prevent x-on:click="run('{{ $tool }}')">
                        @if ($tools[$tool][1])<x-sk::icon :name="$tools[$tool][1]" />@else{{ strtoupper($tool) }}@endif
                    </button>
                    @php($first = false)
                @endif
            @endforeach
        </div>
        <div class="sk-editor-link" x-show="linkOpen" x-cloak x-on:keydown.escape.stop.prevent="restore()" x-on:input.stop x-on:change.stop>
            <input type="text" inputmode="url" class="sk-input sk-input-sm" x-ref="url" x-model="linkUrl" placeholder="https://" aria-label="Alamat tautan" autocomplete="off"
                x-bind:aria-invalid="linkError" x-on:keydown.enter.prevent="applyLink()">
            <button type="button" class="sk-btn sk-btn-sm sk-btn-primary" x-on:click="applyLink()">Pasang</button>
            <button type="button" class="sk-btn sk-btn-sm sk-btn-ghost" x-show="active.link" x-on:click="removeLink()">Hapus</button>
            <button type="button" class="sk-btn sk-btn-sm sk-btn-ghost sk-btn-icon" x-on:click="restore()" aria-label="Batal"><x-sk::icon name="x" /></button>
        </div>
        <div class="sk-editor-body sk-prose" x-ref="body" contenteditable="{{ $off ? 'false' : 'true' }}" role="textbox" aria-multiline="true"
            aria-label="{{ $label ?? $placeholder ?? 'Editor teks' }}" @if($required) aria-required="true" @endif @if($off) aria-disabled="true" @endif
            @if($f->error) aria-invalid="true" @endif @if($f->describedBy($hint)) aria-describedby="{{ $f->describedBy($hint) }}" @endif
            data-placeholder="{{ $placeholder }}" :class="empty && 'is-empty'" style="min-height:{{ $minHeight }};max-height:{{ $maxHeight }}"
            x-on:input.stop="update()" x-on:blur="update()" x-on:keydown="keydown($event)" x-on:paste="paste($event)" x-on:drop="if ($event.dataTransfer.files.length) $event.preventDefault()"></div>
        {{-- Nilai form. Fokus (klik label atau validasi browser) diteruskan ke editor. --}}
        <textarea class="sk-editor-value" x-ref="input" id="{{ $f->id }}" tabindex="-1" aria-hidden="true" x-on:focus="$refs.body.focus()"
            @if($f->name && ! $f->wire) name="{{ $f->name }}" @endif
            @if($required) required @endif
            {{ $attributes->except(['class', 'id', 'name']) }}>{{ $f->value($value) }}</textarea>
    </div>
</x-sk::field>
