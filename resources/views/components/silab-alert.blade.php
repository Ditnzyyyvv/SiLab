{{--
    From Uiverse.io by mustafa7799 - https://uiverse.io/mustafa7799/horrible-ape-80
    MIT License, Copyright (c) mustafa7799 (CodeM.)
--}}
@props([
    'type' => 'error',
    'title' => null,
    'message' => null,
    'dismissible' => true,
])

@php
    $variant = match ($type) {
        'success' => 'success',
        'warning' => 'warning',
        'info' => 'info',
        default => 'error',
    };

    $defaultTitle = match ($variant) {
        'success' => 'Berhasil',
        'warning' => 'Peringatan',
        'info' => 'Informasi',
        default => 'Terjadi Kesalahan',
    };

    $resolvedTitle = $title ?? $defaultTitle;
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-1"
    role="{{ $variant === 'error' ? 'alert' : 'status' }}"
    {{ $attributes->merge(['class' => "silab-alert-card silab-alert-card--{$variant}"]) }}
>
    <span class="silab-alert-card__inner">
        @if($variant === 'success')
            <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" class="silab-alert-card__icon" aria-hidden="true">
                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"></path>
            </svg>
        @elseif($variant === 'info')
            <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" class="silab-alert-card__icon" aria-hidden="true">
                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"></path>
            </svg>
        @else
            <svg viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" class="silab-alert-card__icon" aria-hidden="true">
                <path d="m569.517 440.013c18.458 31.994-4.711 71.987-41.577 71.987h-479.886c-36.937 0-59.999-40.055-41.577-71.987l239.946-416.028c18.467-32.009 64.72-31.951 83.154 0zm-281.517-86.013c-25.405 0-46 20.595-46 46s20.595 46 46 46 46-20.595 46-46-20.595-46-46-46zm-43.673-165.346 7.418 136c.347 6.364 5.609 11.346 11.982 11.346h48.546c6.373 0 11.635-4.982 11.982-11.346l7.418-136c.375-6.874-5.098-12.654-11.982-12.654h-63.383c-6.884 0-12.356 5.78-11.981 12.654z"></path>
            </svg>
        @endif

        <div class="silab-alert-card__body">
            @if($resolvedTitle)
                <div class="silab-alert-card__title">{{ $resolvedTitle }}</div>
            @endif
            <div class="silab-alert-card__text">
                {{ $message ?? $slot }}
            </div>
        </div>

        @if($dismissible)
            <button type="button" @click="show = false" class="silab-alert-card__close" aria-label="Tutup pemberitahuan" title="Tutup">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </span>
</div>
