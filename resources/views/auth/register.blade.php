<x-auth-split-layout>
    <x-slot:title>Daftar Akun - JelangPulang</x-slot:title>
    <x-slot:heading>Buat Akun JelangPulang</x-slot:heading>
    <x-slot:subheading>Daftar agar riwayat pesanan dan profilmu tersimpan otomatis.</x-slot:subheading>

    @if($errors->any())
        <div role="alert" class="mb-5 p-3.5 rounded-card bg-danger text-surface flex items-start gap-2.5">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" x2="12" y1="8" y2="12" />
                <line x1="12" x2="12.01" y1="16" y2="16" />
            </svg>
            <div class="text-xs space-y-1">
                <p class="font-semibold text-sm">Pendaftaran belum dapat diproses</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST"
          action="/register"
          x-data="{ submitting: false }"
          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true"
          class="space-y-3.5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="name" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                    Nama Lengkap <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <div class="relative flex items-center">
                    <svg class="w-4 h-4 text-coffee-800/75 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Nama lengkap"
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                           class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('name') border-danger @else border-coffee-800/50 @enderror">
                </div>
                @error('name')
                    <p id="name-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                    No. WhatsApp <span class="font-normal text-ink-secondary">(Opsional)</span>
                </label>
                <div class="relative flex items-center">
                    <svg class="w-4 h-4 text-coffee-800/75 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone') }}"
                           autocomplete="tel"
                           placeholder="081234567890"
                           @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                           class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('phone') border-danger @else border-coffee-800/50 @enderror">
                </div>
                @error('phone')
                    <p id="phone-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                Alamat Email <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <div class="relative flex items-center">
                <svg class="w-4 h-4 text-coffee-800/75 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="16" x="2" y="4" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                </svg>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       placeholder="nama@email.com"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('email') border-danger @else border-coffee-800/50 @enderror">
            </div>
            @error('email')
                <p id="email-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
            @else
                <p class="text-[11px] text-ink-secondary mt-1.5">Kode OTP 6 digit akan dikirim ke email ini untuk verifikasi pendaftaran.</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="password" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                    Kata Sandi <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <div class="relative flex items-center">
                    <svg class="w-4 h-4 text-coffee-800/75 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Min. 6 karakter"
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                           class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('password') border-danger @else border-coffee-800/50 @enderror">
                </div>
                @error('password')
                    <p id="password-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                    Konfirmasi Sandi <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <div class="relative flex items-center">
                    <svg class="w-4 h-4 text-coffee-800/75 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi kata sandi"
                           @error('password_confirmation') aria-invalid="true" aria-describedby="password-confirmation-error" @enderror
                           class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('password_confirmation') border-danger @else border-coffee-800/50 @enderror">
                </div>
                @error('password_confirmation')
                    <p id="password-confirmation-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit"
                :disabled="submitting"
                class="w-full min-h-11 py-3 px-6 rounded-input bg-coffee-800 text-surface font-body text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center gap-2 mt-2">
            <svg x-cloak
                 x-show="submitting"
                 class="w-4 h-4 animate-spin motion-reduce:animate-none"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M21 12a9 9 0 1 1-6.219-8.56" />
            </svg>
            <span x-text="submitting ? 'Mendaftarkan...' : 'Daftar Sekarang'">Daftar Sekarang</span>
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-ink-secondary flex flex-wrap items-center justify-center gap-1">
        <span>Sudah punya akun?</span>
        <a href="/login" class="min-h-11 inline-flex items-center px-1 font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4">
            Masuk di sini
        </a>
    </div>
</x-auth-split-layout>
