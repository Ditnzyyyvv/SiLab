<section>
    <header>
        <h2 class="text-base font-bold text-slate-900">
            Informasi Profil & Foto Wajah
        </h2>

        <p class="mt-1 text-xs text-slate-500">
            Pasang foto profil dari galeri perangkat Anda serta perbarui nama lengkap, kelas/jabatan, nomor HP, dan alamat email.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form
        method="post"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data"
        class="mt-5 space-y-5"
        x-data="{
            previewUrl: @js($user->avatar_url),
            removeAvatar: false,
            fileName: '',
            onFileChange(event) {
                const file = event.target.files[0];
                if (!file) return;
                this.removeAvatar = false;
                this.fileName = file.name;
                this.previewUrl = URL.createObjectURL(file);
            },
            clearPhoto() {
                this.previewUrl = null;
                this.removeAvatar = true;
                this.fileName = '';
                if (this.$refs.avatarInput) {
                    this.$refs.avatarInput.value = '';
                }
            }
        }"
    >
        @csrf
        @method('patch')
        <input type="hidden" name="hapus_avatar" :value="removeAvatar ? 1 : 0">

        <!-- Foto Profil dari Galeri -->
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="relative shrink-0">
                <template x-if="previewUrl">
                    <img
                        :src="previewUrl"
                        alt="Foto Profil {{ $user->name }}"
                        class="w-20 h-20 rounded-full object-cover border-2 border-white ring-2 ring-indigo-500/30 shadow-sm"
                        referrerpolicy="no-referrer"
                    />
                </template>
                <template x-if="!previewUrl">
                    <div class="w-20 h-20 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-xl flex items-center justify-center border-2 border-white ring-2 ring-indigo-200 shadow-sm">
                        {{ strtoupper(substr($user->name ?: $user->email, 0, 2)) }}
                    </div>
                </template>
            </div>

            <div class="flex-1 space-y-2">
                <div>
                    <p class="text-xs font-bold text-slate-900">Foto Profil (Galeri / Kamera)</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Gunakan foto wajah yang jelas agar mudah dikenali Admin, Teknisi, dan pengguna lab. Format JPG, PNG, atau WebP (maks. 2 MB).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                    <input
                        x-ref="avatarInput"
                        id="avatar"
                        name="avatar"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden"
                        @change="onFileChange($event)"
                    />
                    <button
                        type="button"
                        @click="$refs.avatarInput.click()"
                        class="inline-flex items-center px-3.5 py-1.5 bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-semibold rounded-lg shadow-xs transition-colors"
                    >
                        <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Pilih dari Galeri
                    </button>

                    <button
                        type="button"
                        x-show="previewUrl"
                        @click="clearPhoto()"
                        style="display: none;"
                        class="inline-flex items-center px-3 py-1.5 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-semibold rounded-lg transition-colors"
                    >
                        Hapus Foto
                    </button>

                    <span x-show="fileName" x-text="fileName" class="text-[11px] font-medium text-emerald-700 truncate max-w-[180px]" style="display: none;"></span>
                </div>

                <x-input-error class="mt-1" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-sm" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full text-sm" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-xs mt-2 text-slate-800">
                        Alamat email Anda belum diverifikasi.

                        <button form="send-verification" class="underline text-xs text-indigo-600 hover:text-indigo-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Klik di sini untuk mengirim ulang tautan verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-xs text-emerald-600">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="kelas_jabatan" value="Kelas / Jabatan (Opsional)" />
            <x-text-input id="kelas_jabatan" name="kelas_jabatan" type="text" class="mt-1 block w-full text-sm" :value="old('kelas_jabatan', $user->kelas_jabatan)" placeholder="Contoh: XI RPL 2 / Guru Produktif" />
            <x-input-error class="mt-1.5" :messages="$errors->get('kelas_jabatan')" />
        </div>

        <div>
            <x-input-label for="no_hp" value="Nomor HP / WhatsApp (Opsional)" />
            <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full text-sm" :value="old('no_hp', $user->no_hp)" placeholder="Contoh: 081234567890" />
            <x-input-error class="mt-1.5" :messages="$errors->get('no_hp')" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition-colors">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-semibold text-emerald-600"
                >✓ Perubahan profil tersimpan.</p>
            @endif
        </div>
    </form>
</section>
