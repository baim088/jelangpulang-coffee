<x-customer-layout>
    <x-slot:title>Daftar Akun - JelangPulang</x-slot:title>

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
                    Buat Akun Pelanggan
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5">
                    Simpan riwayat pesanan dan nikmati pesan cepat setiap sore.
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
                  class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Nama Lengkap <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Nama lengkap Anda"
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('name') border-danger @else border-beige-300 @enderror">
                    @error('name')
                        <p id="name-error" role="alert" class="text-danger text-xs font-medium mt-1.5 flex items-center gap-1.5">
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
                    <label for="email" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Alamat Email <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nama@email.com"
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
                    <label for="phone" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Nomor WhatsApp / HP <span class="font-normal text-ink-secondary">(Opsional)</span>
                    </label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone') }}"
                           autocomplete="tel"
                           placeholder="081234567890"
                           @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('phone') border-danger @else border-beige-300 @enderror">
                    @error('phone')
                        <p id="phone-error" role="alert" class="text-danger text-xs font-medium mt-1.5 flex items-center gap-1.5">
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
                        Kata Sandi (Min. 6 Karakter) <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Minimal 6 karakter"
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

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi kata sandi"
                           @error('password_confirmation') aria-invalid="true" aria-describedby="password-confirmation-error" @enderror
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 @error('password_confirmation') border-danger @else border-beige-300 @enderror">
                    @error('password_confirmation')
                        <p id="password-confirmation-error" role="alert" class="text-danger text-xs font-medium mt-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <button type="submit"
                        :disabled="submitting"
                        class="w-full min-h-11 py-3 px-6 rounded-full bg-coffee-800 text-surface font-body text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center gap-2 mt-2">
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

            <div class="mt-6 pt-4 border-t border-beige-200 text-center text-sm text-ink-secondary flex flex-wrap items-center justify-center gap-1">
                <span>Sudah punya akun?</span>
                <a href="/login" class="min-h-11 inline-flex items-center px-1 font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4">
                    Masuk di sini
                </a>
            </div>
        </div>
    </div>
</x-customer-layout>
