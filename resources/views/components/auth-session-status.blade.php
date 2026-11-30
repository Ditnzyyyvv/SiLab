@props(['status'])

@if ($status)
    <x-silab-alert type="success" title="Berhasil" :message="$status" {{ $attributes }} />
@endif
