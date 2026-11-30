{{--
    Global Action Confirmation Modal styled with the SiLab / Uiverse.io Hint Block aesthetic
    (Reference: Uiverse.io by mustafa7799 - https://uiverse.io/mustafa7799/horrible-ape-80, MIT License)
--}}
<div
    x-data="{
        open: false,
        title: 'Konfirmasi Tindakan',
        message: 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        type: 'danger',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        targetForm: null,

        showModal(detail) {
            this.title = detail.title || 'Konfirmasi Tindakan';
            this.message = detail.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            this.type = ['danger', 'error', 'success', 'warning', 'info'].includes(detail.type) ? detail.type : 'danger';
            this.confirmText = detail.confirmText || 'Ya, Lanjutkan';
            this.cancelText = detail.cancelText || 'Batal';
            this.targetForm = detail.form || null;
            this.open = true;
            this.$nextTick(() => {
                if (this.$refs.confirmBtn) this.$refs.confirmBtn.focus();
            });
        },

        closeModal() {
            this.open = false;
            this.targetForm = null;
        },

        confirmAction() {
            const form = this.targetForm;
            this.open = false;
            this.targetForm = null;
            if (form) {
                form.dataset.silabConfirmed = 'true';
                form.submit();
            }
        },

        get alertVariantClass() {
            if (this.type === 'success') return 'silab-alert-card--success';
            if (this.type === 'warning') return 'silab-alert-card--warning';
            if (this.type === 'info') return 'silab-alert-card--info';
            return 'silab-alert-card--error';
        },

        get confirmButtonClass() {
            if (this.type === 'success') return 'bg-emerald-600 hover:bg-emerald-700 focus-visible:ring-emerald-500 shadow-emerald-600/20';
            if (this.type === 'warning') return 'bg-amber-600 hover:bg-amber-700 focus-visible:ring-amber-500 shadow-amber-600/20';
            if (this.type === 'info') return 'bg-indigo-600 hover:bg-indigo-700 focus-visible:ring-indigo-500 shadow-indigo-600/20';
            return 'bg-rose-600 hover:bg-rose-700 focus-visible:ring-rose-500 shadow-rose-600/20';
        }
    }"
    x-on:silab-confirm.window="showModal($event.detail)"
    x-on:keydown.escape.window="if (open) closeModal()"
    x-show="open"
    x-cloak
    style="display: none;"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="silab-confirm-title"
>
    <!-- Backdrop -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="closeModal()"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-[2px]"
    ></div>

    <!-- Modal Card -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden"
    >
        <!-- Hint Block Body -->
        <div class="p-5">
            <div class="silab-alert-card !shadow-none !animate-none" :class="alertVariantClass">
                <span class="silab-alert-card__inner">
                    <!-- Success Icon -->
                    <svg x-show="type === 'success'" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" class="silab-alert-card__icon" aria-hidden="true">
                        <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"></path>
                    </svg>
                    <!-- Info Icon -->
                    <svg x-show="type === 'info'" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" class="silab-alert-card__icon" aria-hidden="true">
                        <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"></path>
                    </svg>
                    <!-- Danger / Warning Triangle Icon -->
                    <svg x-show="type !== 'success' && type !== 'info'" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" class="silab-alert-card__icon" aria-hidden="true">
                        <path d="m569.517 440.013c18.458 31.994-4.711 71.987-41.577 71.987h-479.886c-36.937 0-59.999-40.055-41.577-71.987l239.946-416.028c18.467-32.009 64.72-31.951 83.154 0zm-281.517-86.013c-25.405 0-46 20.595-46 46s20.595 46 46 46 46-20.595 46-46-20.595-46-46-46zm-43.673-165.346 7.418 136c.347 6.364 5.609 11.346 11.982 11.346h48.546c6.373 0 11.635-4.982 11.982-11.346l7.418-136c.375-6.874-5.098-12.654-11.982-12.654h-63.383c-6.884 0-12.356 5.78-11.981 12.654z"></path>
                    </svg>

                    <div class="silab-alert-card__body">
                        <h3 id="silab-confirm-title" class="silab-alert-card__title text-sm" x-text="title"></h3>
                        <p class="silab-alert-card__text mt-1" x-text="message"></p>
                    </div>
                </span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
            <button
                type="button"
                @click="closeModal()"
                class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-xl transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                x-ref="confirmBtn"
                @click="confirmAction()"
                :class="confirmButtonClass"
                class="px-4 py-2 text-xs font-semibold text-white rounded-xl shadow-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1"
                x-text="confirmText"
            ></button>
        </div>
    </div>
</div>

<script>
    if (!window.__silabConfirmListenerAttached) {
        window.__silabConfirmListenerAttached = true;
        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form || !form.matches || !form.matches('form[data-confirm-message]')) {
                return;
            }
            if (form.dataset.silabConfirmed === 'true') {
                delete form.dataset.silabConfirmed;
                return;
            }
            // Validate required inputs before prompting confirmation
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                form.reportValidity();
                event.preventDefault();
                return;
            }
            event.preventDefault();
            window.dispatchEvent(new CustomEvent('silab-confirm', {
                detail: {
                    form: form,
                    title: form.dataset.confirmTitle || 'Konfirmasi Tindakan',
                    message: form.dataset.confirmMessage,
                    type: form.dataset.confirmType || 'danger',
                    confirmText: form.dataset.confirmButton || 'Ya, Lanjutkan',
                    cancelText: form.dataset.confirmCancel || 'Batal',
                }
            }));
        }, true);
    }
</script>
