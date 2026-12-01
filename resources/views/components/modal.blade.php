{{--
  Buka: <button data-sk-modal-open="id">, SK.modal.open('id'), atau Livewire: $this->dispatch('sk-modal-open', id: 'id')
  Tutup: tombol [data-sk-modal-close], ESC, klik backdrop (kecuali static).
--}}
@props(['id', 'title' => null, 'description' => null, 'size' => null, 'static' => false])
<dialog id="{{ $id }}" wire:ignore.self aria-labelledby="{{ $id }}-title"
    {{ $attributes->class(['sk-modal', "sk-modal-{$size}" => $size]) }} @if($static) data-sk-static @endif>
    @if ($title || isset($header))
        <div class="sk-modal-header">
            @isset($header){{ $header }}@else
                <div>
                    <div class="sk-modal-title" id="{{ $id }}-title">{{ $title }}</div>
                    @if ($description)<div class="sk-modal-desc">{{ $description }}</div>@endif
                </div>
            @endisset
            <button type="button" class="sk-modal-close" data-sk-modal-close aria-label="Tutup"><x-sk::icon name="x" /></button>
        </div>
    @endif
    <div class="sk-modal-body">{{ $slot }}</div>
    @isset($footer)<div class="sk-modal-footer">{{ $footer }}</div>@endisset
</dialog>
