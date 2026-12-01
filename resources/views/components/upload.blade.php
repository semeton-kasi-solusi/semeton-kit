@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'required' => false,
    'multiple' => false, 'accept' => null,
    'maxSize' => null,    // KB
    'maxFiles' => null,
    'title' => null,
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $fieldName = $f->name && ! $f->wire ? ($multiple && ! str_ends_with($f->name, '[]') ? $f->name.'[]' : $f->name) : null;
    $cfg = array_filter(['multiple' => $multiple, 'accept' => $accept, 'maxSize' => $maxSize, 'maxFiles' => $maxFiles]);
    $autoHint = collect([
        $accept ? 'Format: '.collect(explode(',', $accept))->map(fn ($a) => strtoupper(ltrim(trim($a), '.')))->map(fn ($a) => str_replace('/*', '', $a))->implode(', ') : null,
        $maxSize ? 'Maks. '.($maxSize >= 1024 ? round($maxSize / 1024, 1).' MB' : $maxSize.' KB') : null,
        $maxFiles ? 'hingga '.$maxFiles.' file' : null,
    ])->filter()->implode(' · ');
@endphp
<x-sk::field :label="$label" :for="$f->id" :required="$required" :class="$attributes->get('class')" :x-data="'skUpload('.\Illuminate\Support\Js::from((object) $cfg).')'">
    <label for="{{ $f->id }}" class="sk-dropzone" :class="{ 'is-dragover': dragover }" @class(['is-invalid' => $f->error])
        x-on:dragover.prevent="dragover = true" x-on:dragleave.prevent="dragover = false" x-on:drop.prevent="onDrop($event)">
        <input x-ref="input" type="file" id="{{ $f->id }}"
            @if($fieldName) name="{{ $fieldName }}" @endif
            @if($multiple) multiple @endif
            @if($accept) accept="{{ $accept }}" @endif
            @if($required) required @endif
            @if($f->error) aria-invalid="true" @endif
            {{ $attributes->except(['class', 'id', 'name']) }}>
        <span class="sk-dropzone-icon"><x-sk::icon name="upload" /></span>
        <span class="sk-dropzone-title">{!! $title ?? 'Tarik file ke sini atau <u>pilih file</u>' !!}</span>
        @if ($hint || $autoHint)<span class="sk-dropzone-hint">{{ $hint ?? $autoHint }}</span>@endif
    </label>

    <div class="sk-progress" x-show="uploading" x-cloak style="margin-top:.5rem"><span :style="`width:${progress}%`"></span></div>

    <div class="sk-upload-list" x-show="files.length || rejected.length" x-cloak>
        <template x-for="(file, i) in files" :key="file.name + i">
            <div class="sk-upload-item">
                <span class="sk-upload-thumb" :style="file.url ? `background-image:url('${file.url}')` : ''" x-text="file.url ? '' : file.ext"></span>
                <span class="sk-upload-meta"><span class="sk-upload-name" x-text="file.name"></span><span class="sk-upload-size" x-text="file.size"></span></span>
                <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" x-on:click="remove(i)" :aria-label="`Hapus ${file.name}`"><x-sk::icon name="x" /></button>
            </div>
        </template>
        <template x-for="(file, i) in rejected" :key="'r' + file.name + i">
            <div class="sk-upload-item is-error" role="alert">
                <span class="sk-upload-thumb"><x-sk::icon name="warning" style="width:1rem;height:1rem;color:var(--sk-danger)" /></span>
                <span class="sk-upload-meta"><span class="sk-upload-name" x-text="file.name"></span><span class="sk-upload-size" x-text="file.error"></span></span>
                <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" x-on:click="dismissRejected(i)" aria-label="Tutup"><x-sk::icon name="x" /></button>
            </div>
        </template>
    </div>
    {{ $slot }}
    @if ($f->error)<p class="sk-error" id="{{ $f->id }}-error">{{ $f->error }}</p>@endif
</x-sk::field>
