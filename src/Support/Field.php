<?php

namespace Semeton\Kit\Support;

use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\ComponentAttributeBag;

/** Resolusi name/id/error/old() yang sama untuk semua komponen form. */
class Field
{
    public string $name;
    public string $key;     // notasi titik untuk $errors & old()
    public string $id;
    public ?string $error;
    public bool $wire;      // dipakai dengan wire:model?

    public function __construct(ComponentAttributeBag $attributes, ?string $name, ?string $id, ?string $error, $errors = null)
    {
        $model = null;
        foreach ($attributes->getAttributes() as $k => $v) {
            if (str_starts_with($k, 'wire:model')) {
                $model = $v;
                break;
            }
        }
        $this->wire = $model !== null;
        $this->name = (string) ($name ?? $attributes->get('name') ?? $model ?? '');
        $this->key = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $this->name), '.');
        $this->id = $id ?? $attributes->get('id') ?? ($this->name !== '' ? 'sk-'.Str::slug(str_replace('.', '-', $this->key)) : 'sk-'.Str::random(6));

        if ($error === null && $this->key !== '' && $errors instanceof ViewErrorBag) {
            $error = $errors->first($this->key) ?: $errors->first($this->key.'.*') ?: null;
        }
        $this->error = $error ?: null;
    }

    public static function make(ComponentAttributeBag $attributes, ?string $name = null, ?string $id = null, ?string $error = null, $errors = null): static
    {
        return new static($attributes, $name, $id, $error, $errors);
    }

    /** Nilai awal: old() untuk form biasa; diabaikan bila memakai wire:model. */
    public function value($default = null)
    {
        if ($this->wire || $this->key === '') {
            return $default;
        }

        return old($this->key, $default);
    }

    public function describedBy(?string $hint): ?string
    {
        return $this->error ? $this->id.'-error' : ($hint ? $this->id.'-hint' : null);
    }
}
