{{-- Tampilkan flash session sebagai toast. Taruh sekali di layout (sesudah @skScripts). --}}
@php
    $items = (array) session('sk-toast', []);
    foreach (['success' => 'success', 'status' => 'success', 'error' => 'error', 'warning' => 'warning', 'info' => 'info'] as $key => $type) {
        if (is_string(session($key))) $items[] = ['type' => $type, 'message' => session($key)];
    }
@endphp
@if ($items)
    <script type="application/json" data-sk-flash>@json(array_values($items))</script>
@endif
