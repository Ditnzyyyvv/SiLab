<x-app-layout>
    <x-slot name="header">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pengaturan Profil Akun</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola foto profil, informasi pribadi, nomor kontak, dan keamanan kata sandi akun Anda</p>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-4xl">
        <div class="p-5 sm:p-7 bg-white shadow-xs border border-slate-200 rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-5 sm:p-7 bg-white shadow-xs border border-slate-200 rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-5 sm:p-7 bg-white shadow-xs border border-slate-200 rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
