<x-auth-split-layout>
    <x-slot:title>Masuk - JelangPulang</x-slot:title>
    <x-slot:heading>Selamat Datang Kembali</x-slot:heading>
    <x-slot:subheading>Masuk untuk memesan menu favorit dan memantau pesananmu.</x-slot:subheading>

    @if($errors->any())
        <div role="alert" class="mb-5 p-3.5 rounded-card bg-danger text-surface flex items-start gap-2.5">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" x2="12" y1="8" y2="12" />
                <line x1="12" x2="12.01" y1="16" y2="16" />
            </svg>
            <div class="text-xs space-y-1">
                <p class="font-semibold text-sm">Gagal masuk ke akun</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST"
          action="/login"
          x-data="{ submitting: false }"
          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true"
          class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                Email atau Nomor WhatsApp <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <div class="relative flex items-center">
                <svg class="w-4 h-4 text-coffee-800/75 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="16" x="2" y="4" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                </svg>
                <input type="text"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="nama@email.com atau 081234567890"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('email') border-danger @else border-coffee-800/50 @enderror">
            </div>
            @error('email')
                <p id="email-error" role="alert" class="text-danger text-xs font-medium mt-1.5 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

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
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                       class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('password') border-danger @else border-coffee-800/50 @enderror">
            </div>
            @error('password')
                <p id="password-error" role="alert" class="text-danger text-xs font-medium mt-1.5 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="pt-0.5 flex flex-wrap items-center justify-between gap-2">
            <label for="remember" class="inline-flex items-center gap-2.5 min-h-11 text-xs font-medium text-ink-secondary cursor-pointer select-none">
                <input type="checkbox"
                       id="remember"
                       name="remember"
                       {{ old('remember') ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-beige-300 text-coffee-800 accent-coffee-800 focus:ring-2 focus:ring-coffee-800">
                <span>Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}" class="min-h-11 inline-flex items-center px-1 text-xs font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4">
                Lupa kata sandi?
            </a>
        </div>

        <button type="submit"
                :disabled="submitting"
                class="w-full min-h-11 py-3 px-6 rounded-input bg-coffee-800 text-surface font-body text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center gap-2 mt-1">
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
            <span x-text="submitting ? 'Memproses...' : 'Masuk ke Akun'">Masuk ke Akun</span>
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-ink-secondary flex flex-wrap items-center justify-center gap-1">
        <span>Belum punya akun?</span>
        <a href="/register" class="min-h-11 inline-flex items-center px-1 font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4">
            Daftar sekarang
        </a>
    </div>
</x-auth-split-layout>
