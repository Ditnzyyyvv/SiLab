<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiLab') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/silab-logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased h-full text-slate-800" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex bg-slate-50">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Container -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Topbar Navigation -->
                @php
                    $authUser = Auth::user();
                    $authRole = $authUser->role ?? 'member';
                    $roleLabel = match ($authRole) {
                        'admin' => 'Administrator',
                        'teknisi' => 'Teknisi Lab',
                        default => 'Member',
                    };
                    $homeRoute = match ($authRole) {
                        'admin' => route('admin.dashboard'),
                        'teknisi' => route('teknisi.dashboard'),
                        default => route('member.dashboard'),
                    };

                    $breadcrumbs = match (true) {
                        request()->routeIs('admin.dashboard') => [['label' => 'Dashboard Administrator']],
                        request()->routeIs('admin.labs.index') => [['label' => 'Master Data'], ['label' => 'Data Laboratorium']],
                        request()->routeIs('admin.labs.create') => [['label' => 'Data Laboratorium', 'url' => route('admin.labs.index')], ['label' => 'Tambah Lab']],
                        request()->routeIs('admin.labs.edit') => [['label' => 'Data Laboratorium', 'url' => route('admin.labs.index')], ['label' => 'Ubah Lab']],
                        request()->routeIs('admin.kategoris.index') => [['label' => 'Master Data'], ['label' => 'Kategori Aset']],
                        request()->routeIs('admin.kategoris.create') => [['label' => 'Kategori Aset', 'url' => route('admin.kategoris.index')], ['label' => 'Tambah Kategori']],
                        request()->routeIs('admin.kategoris.edit') => [['label' => 'Kategori Aset', 'url' => route('admin.kategoris.index')], ['label' => 'Ubah Kategori']],
                        request()->routeIs('admin.asets.index') => [['label' => 'Master Data'], ['label' => 'Inventaris Aset']],
                        request()->routeIs('admin.asets.create') => [['label' => 'Inventaris Aset', 'url' => route('admin.asets.index')], ['label' => 'Tambah Aset']],
                        request()->routeIs('admin.asets.show') => [['label' => 'Inventaris Aset', 'url' => route('admin.asets.index')], ['label' => 'Detail Aset']],
                        request()->routeIs('admin.asets.edit') => [['label' => 'Inventaris Aset', 'url' => route('admin.asets.index')], ['label' => 'Ubah Aset']],
                        request()->routeIs('admin.users.index') => [['label' => 'Master Data'], ['label' => 'Manajemen Pengguna']],
                        request()->routeIs('admin.users.create') => [['label' => 'Manajemen Pengguna', 'url' => route('admin.users.index')], ['label' => 'Tambah Pengguna']],
                        request()->routeIs('admin.users.edit') => [['label' => 'Manajemen Pengguna', 'url' => route('admin.users.index')], ['label' => 'Edit Pengguna']],
                        request()->routeIs('admin.tikets.index') => [['label' => 'Pengaduan'], ['label' => 'Validasi & Tiket']],
                        request()->routeIs('admin.tikets.show') => [['label' => 'Validasi & Tiket', 'url' => route('admin.tikets.index')], ['label' => 'Detail Tiket']],
                        request()->routeIs('admin.laporan.index') => [['label' => 'Laporan'], ['label' => 'Pusat Laporan']],
                        request()->routeIs('admin.laporan.aset') => [['label' => 'Pusat Laporan', 'url' => route('admin.laporan.index')], ['label' => 'Laporan Aset']],
                        request()->routeIs('admin.laporan.perbaikan') => [['label' => 'Pusat Laporan', 'url' => route('admin.laporan.index')], ['label' => 'Laporan Perbaikan']],
                        request()->routeIs('teknisi.dashboard') => [['label' => 'Dashboard Teknisi']],
                        request()->routeIs('teknisi.tugas.index') => [['label' => 'Perbaikan'], ['label' => 'Daftar Tugas']],
                        request()->routeIs('teknisi.tugas.show') => [['label' => 'Daftar Tugas', 'url' => route('teknisi.tugas.index')], ['label' => 'Detail Tugas']],
                        request()->routeIs('member.dashboard') => [['label' => 'Dashboard Member']],
                        request()->routeIs('member.tikets.index') => [['label' => 'Pengaduan'], ['label' => 'Tiket Saya']],
                        request()->routeIs('member.tikets.create') => [['label' => 'Tiket Saya', 'url' => route('member.tikets.index')], ['label' => 'Buat Tiket Baru']],
                        request()->routeIs('member.tikets.show') => [['label' => 'Tiket Saya', 'url' => route('member.tikets.index')], ['label' => 'Detail Tiket']],
                        request()->routeIs('notifikasi.*') => [['label' => 'Notifikasi']],
                        request()->routeIs('profile.*') => [['label' => 'Pengaturan Profil']],
                        default => [['label' => 'Dashboard']],
                    };
                @endphp
                <header class="bg-white/95 backdrop-blur-sm border-b border-slate-200/80 sticky top-0 z-30">
                    <div class="flex items-center justify-between gap-4 h-16 px-4 sm:px-6 lg:px-8">
                        <!-- Left Topbar: Mobile Hamburger + Breadcrumb -->
                        <div class="flex items-center gap-3 min-w-0">
                            <button 
                                @click="sidebarOpen = true" 
                                class="p-2 -ml-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 lg:hidden focus:outline-none shrink-0"
                                aria-label="Buka Menu"
                            >
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm min-w-0">
                                <a href="{{ $homeRoute }}" class="inline-flex items-center gap-1.5 text-slate-400 hover:text-indigo-600 transition-colors shrink-0" title="Ke Dashboard">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span class="hidden md:inline font-semibold text-slate-500 hover:text-indigo-600">SiLab</span>
                                </a>

                                @foreach($breadcrumbs as $crumb)
                                    <svg class="w-4 h-4 text-slate-300 shrink-0 {{ !$loop->last ? 'hidden sm:block' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                    @if(!$loop->last)
                                        @if(isset($crumb['url']))
                                            <a href="{{ $crumb['url'] }}" class="hidden sm:inline font-medium text-slate-500 hover:text-indigo-600 transition-colors truncate">
                                                {{ $crumb['label'] }}
                                            </a>
                                        @else
                                            <span class="hidden sm:inline font-medium text-slate-500 truncate">
                                                {{ $crumb['label'] }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="font-semibold text-slate-800 truncate">
                                            {{ $crumb['label'] }}
                                        </span>
                                    @endif
                                @endforeach
                            </nav>
                        </div>

                        <!-- Right Topbar Controls -->
                        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                            <!-- In-app Notification Dropdown (FR-28) -->
                            @php
                                $unreadNotifsCount = $authUser->unreadNotifications->count();
                                $quickNotifs = $authUser->notifications()->take(5)->get();
                            @endphp
                            <div class="relative" x-data="{ notifOpen: false }">
                                {{--
                                    From Uiverse.io by vinodjangid07 - https://uiverse.io/vinodjangid07/tricky-bullfrog-41
                                    MIT License, Copyright (c) vinodjangid07 (Vinod Jangid)
                                --}}
                                <button 
                                    type="button"
                                    @click="notifOpen = !notifOpen" 
                                    class="silab-notif-btn focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                                    aria-label="Notifikasi"
                                    title="Notifikasi"
                                >
                                    <svg viewBox="0 0 448 512" class="silab-notif-bell" aria-hidden="true">
                                        <path d="M224 0c-17.7 0-32 14.3-32 32V49.9C119.5 61.4 64 124.2 64 200v33.4c0 45.4-15.5 89.5-43.8 124.9L5.3 377c-5.8 7.2-6.9 17.1-2.9 25.4S14.8 416 24 416H424c9.2 0 17.6-5.3 21.6-13.6s2.9-18.2-2.9-25.4l-14.9-18.6C399.5 322.9 384 278.8 384 233.4V200c0-75.8-55.5-138.6-128-150.1V32c0-17.7-14.3-32-32-32zm0 96h8c57.4 0 104 46.6 104 104v33.4c0 47.9 13.9 94.6 39.7 134.6H72.3C98.1 328 112 281.3 112 233.4V200c0-57.4 46.6-104 104-104h8zm64 352H224 160c0 17 6.7 33.3 18.7 45.3s28.3 18.7 45.3 18.7s33.3-6.7 45.3-18.7s18.7-28.3 18.7-45.3z"></path>
                                    </svg>
                                    @if($unreadNotifsCount > 0)
                                        <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-rose-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white">
                                            {{ $unreadNotifsCount > 9 ? '9+' : $unreadNotifsCount }}
                                        </span>
                                    @endif
                                </button>

                                <!-- Dropdown Menu -->
                                <div 
                                    x-show="notifOpen" 
                                    @click.away="notifOpen = false" 
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute right-0 mt-2 w-72 sm:w-96 bg-white rounded-xl shadow-xl border border-slate-200 z-50 overflow-hidden"
                                    style="display: none;"
                                >
                                    <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs font-bold text-slate-900">Notifikasi</span>
                                            @if($unreadNotifsCount > 0)
                                                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-700">
                                                    {{ $unreadNotifsCount }} Baru
                                                </span>
                                            @endif
                                        </div>
                                        @if($unreadNotifsCount > 0)
                                            <form action="{{ route('notifikasi.mark-all-read') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800">
                                                    Tandai Dibaca
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                                        @forelse($quickNotifs as $qNotif)
                                            @php
                                                $isUn = is_null($qNotif->read_at);
                                                $qData = $qNotif->data;
                                            @endphp
                                            <a href="{{ route('notifikasi.read', $qNotif->id) }}" class="p-3 block hover:bg-slate-50 transition-colors {{ $isUn ? 'bg-indigo-50/30' : '' }}">
                                                <div class="flex items-start justify-between">
                                                    <span class="text-xs font-bold text-slate-800 line-clamp-1">{{ $qData['judul'] ?? 'Notifikasi' }}</span>
                                                    <span class="text-[10px] text-slate-400 shrink-0 ml-2">{{ $qNotif->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-2 leading-relaxed">
                                                    {{ $qData['pesan'] ?? '' }}
                                                </p>
                                            </a>
                                        @empty
                                            <div class="p-6 text-center text-slate-400 text-xs">
                                                Tidak ada notifikasi saat ini.
                                            </div>
                                        @endforelse
                                    </div>

                                    <div class="p-2.5 bg-slate-50 border-t border-slate-100 text-center">
                                        <a href="{{ route('notifikasi.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                            Lihat Semua Notifikasi →
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="h-6 w-px bg-slate-200"></div>

                            <!-- User Info -->
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 pl-1 pr-1 sm:pr-2 py-1 rounded-xl hover:bg-slate-100/80 transition-colors group" title="Pengaturan Profil">
                                @if($authUser->avatar_url)
                                    <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->nama ?? $authUser->name }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 group-hover:ring-2 group-hover:ring-indigo-500/30 transition-all shrink-0" referrerpolicy="no-referrer" />
                                @else
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center justify-center border border-indigo-200 shrink-0">
                                        {{ strtoupper(substr($authUser->nama ?? $authUser->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="hidden sm:flex flex-col text-left leading-tight">
                                    <span class="text-sm font-semibold text-slate-800 group-hover:text-indigo-600 transition-colors max-w-[160px] truncate">{{ $authUser->nama ?? $authUser->name }}</span>
                                    <span class="text-[11px] font-medium text-slate-400">{{ $roleLabel }}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </header>

                <!-- Page Content Body -->
                <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                    @isset($header)
                        <div class="mb-6 pb-5 border-b border-slate-200/80">
                            {{ $header }}
                        </div>
                    @endisset

                    <!-- Global Flash & Validation Alerts (Uiverse.io Hint Block Style) -->
                    @php
                        $flashStatusMessage = match (session('status')) {
                            'profile-updated' => ['type' => 'success', 'title' => 'Profil Diperbarui', 'message' => 'Informasi profil dan foto akun Anda berhasil disimpan.'],
                            'password-updated' => ['type' => 'success', 'title' => 'Kata Sandi Diperbarui', 'message' => 'Kata sandi akun Anda berhasil diubah.'],
                            'verification-link-sent' => ['type' => 'info', 'title' => 'Verifikasi Terkirim', 'message' => 'Tautan verifikasi baru telah dikirim ke alamat email Anda.'],
                            default => session('status') ? ['type' => 'info', 'title' => 'Informasi', 'message' => session('status')] : null,
                        };
                        $hasGlobalAlerts = session('success') || session('error') || session('warning') || session('info') || $flashStatusMessage || $errors->any();
                    @endphp
                    @if($hasGlobalAlerts)
                        <div class="mb-5 space-y-3">
                            @if(session('success'))
                                <x-silab-alert type="success" :message="session('success')" />
                            @endif

                            @if(session('error'))
                                <x-silab-alert type="error" :message="session('error')" />
                            @endif

                            @if(session('warning'))
                                <x-silab-alert type="warning" :message="session('warning')" />
                            @endif

                            @if(session('info'))
                                <x-silab-alert type="info" :message="session('info')" />
                            @endif

                            @if($flashStatusMessage)
                                <x-silab-alert :type="$flashStatusMessage['type']" :title="$flashStatusMessage['title']" :message="$flashStatusMessage['message']" />
                            @endif

                            @if($errors->any())
                                <x-silab-alert type="error" title="Periksa Kembali Input Anda" :message="$errors->first()" />
                            @endif
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
        <!-- Global Action Confirmation Modal -->
        <x-silab-confirm-modal />
    </body>
</html>
