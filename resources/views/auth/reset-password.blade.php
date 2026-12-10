<x-auth-split-layout>
    <x-slot:title>Atur Ulang Kata Sandi - JelangPulang</x-slot:title>
    <x-slot:heading>Buat Kata Sandi Baru</x-slot:heading>
    <x-slot:subheading>Masukkan kata sandi baru minimal 6 karakter untuk akun pelangganmu.</x-slot:subheading>

    @if($errors->any())
        <div role="alert" class="mb-5 p-3.5 rounded-card bg-danger text-surface flex items-start gap-2.5">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" x2="12" y1="8" y2="12" />
                <line x1="12" x2="12.01" y1="16" y2="16" />
            </svg>
            <div class="text-xs space-y-1">
                <p class="font-semibold text-sm">Kata sandi belum dapat diubah</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST"
          action="{{ route('password.update') }}"
          x-data="{ submitting: false }"
          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true"
          class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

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
                       value="{{ old('email', $email) }}"
                       required
                       autocomplete="email"
                       placeholder="nama@email.com"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('email') border-danger @else border-coffee-800/50 @enderror">
            </div>
            @error('email')
                <p id="email-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                Kata Sandi Baru <span class="text-danger" aria-hidden="true">*</span>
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
                       minlength="6"
                       autofocus
                       autocomplete="new-password"
                       placeholder="Minimal 6 karakter"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                       class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('password') border-danger @else border-coffee-800/50 @enderror">
            </div>
            @error('password')
                <p id="password-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                Konfirmasi Kata Sandi <span class="text-danger" aria-hidden="true">*</span>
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
                       minlength="6"
                       autocomplete="new-password"
                       placeholder="Ulangi kata sandi baru"
                       class="w-full min-h-11 pl-10 pr-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-coffee-800/50 transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800">
            </div>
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
            <span x-text="submitting ? 'Menyimpan...' : 'Simpan Kata Sandi Baru'">Simpan Kata Sandi Baru</span>
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-ink-secondary flex flex-wrap items-center justify-center gap-1">
        <a href="{{ route('login') }}" class="min-h-11 inline-flex items-center px-1 font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4">
            Kembali ke halaman masuk
        </a>
    </div>
</x-auth-split-layout>
