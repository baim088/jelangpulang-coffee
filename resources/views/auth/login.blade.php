<x-customer-layout>
    <x-slot:title>Masuk - JelangPulang</x-slot:title>

    <div class="max-w-md mx-auto px-4 py-10 sm:py-12">
        <div class="bg-surface rounded-modal p-6 sm:p-8 shadow-card border border-beige-200">
            <div class="text-center mb-6">
                <a href="{{ route('home') }}"
                   aria-label="JelangPulang - Kembali ke beranda"
                   class="inline-flex items-center justify-center min-h-11 rounded-lg mb-3">
                    <img src="{{ asset('images/logo.webp') }}"
                         alt="JelangPulang"
                         width="888"
                         height="248"
                         class="h-12 w-auto object-contain mx-auto">
                </a>
                <h1 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">
                    Senang Melihatmu Kembali
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5">
                    Satu tegukan lagi sebelum arah pulang.
                </p>
            </div>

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
                    <input type="text"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="nama@email.com atau 081234567890"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('email') border-danger @else border-beige-300 @enderror">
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
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('password') border-danger @else border-beige-300 @enderror">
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

                <div class="pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2.5 min-h-11 text-xs font-medium text-ink-secondary cursor-pointer select-none">
                        <input type="checkbox"
                               id="remember"
                               name="remember"
                               {{ old('remember') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-beige-300 text-coffee-800 accent-coffee-800 focus:ring-2 focus:ring-coffee-800">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        :disabled="submitting"
                        class="w-full min-h-11 py-3 px-6 rounded-full bg-coffee-800 text-surface font-body text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center gap-2 mt-1">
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

            <div class="mt-6 pt-4 border-t border-beige-200 text-center text-sm text-ink-secondary flex flex-wrap items-center justify-center gap-1">
                <span>Belum punya akun?</span>
                <a href="/register" class="min-h-11 inline-flex items-center px-1 font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4">
                    Daftar sekarang
                </a>
            </div>

            <div class="mt-4 p-3.5 rounded-card bg-cream-100 border border-beige-200 text-xs text-ink-secondary space-y-1.5">
                <p class="font-semibold text-coffee-950">Akun Uji Coba (Seeder Lokal)</p>
                <ul class="space-y-1">
                    <li>Admin: <code class="font-medium text-ink">admin@jelangpulang.test</code> / <code class="font-medium text-ink">password</code></li>
                    <li>Kasir: <code class="font-medium text-ink">kasir@jelangpulang.test</code> / <code class="font-medium text-ink">password</code></li>
                    <li>Pelanggan: <code class="font-medium text-ink">user@jelangpulang.test</code> / <code class="font-medium text-ink">password</code></li>
                </ul>
            </div>
        </div>
    </div>
</x-customer-layout>
