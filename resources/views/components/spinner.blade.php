@props(['size' => null, 'label' => 'Memuat'])
<span {{ $attributes->class(['sk-spinner', "sk-spinner-{$size}" => $size]) }} role="status" aria-label="{{ $label }}"></span>
