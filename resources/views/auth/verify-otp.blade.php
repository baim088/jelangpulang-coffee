<x-auth-split-layout>
    <x-slot:title>Verifikasi OTP Email - JelangPulang</x-slot:title>
    <x-slot:heading>Verifikasi Email Anda</x-slot:heading>
    <x-slot:subheading>Masukkan kode OTP 6 digit yang kami kirimkan ke <strong class="font-semibold text-coffee-950">{{ $email }}</strong>.</x-slot:subheading>

    @if($errors->any())
        <div role="alert" class="mb-5 p-3.5 rounded-card bg-danger text-surface flex items-start gap-2.5">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" x2="12" y1="8" y2="12" />
                <line x1="12" x2="12.01" y1="16" y2="16" />
            </svg>
            <div class="text-xs space-y-1">
                <p class="font-semibold text-sm">Verifikasi OTP gagal</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div x-data="{
        submitting: false,
        resending: false,
        cooldown: {{ (int) $cooldownRemaining }},
        init() {
            if (this.cooldown > 0) {
                const timer = setInterval(() => {
                    if (this.cooldown > 0) {
                        this.cooldown--;
                    } else {
                        clearInterval(timer);
                    }
                }, 1000);
            }
        }
    }" class="space-y-4">

        <form method="POST"
              action="{{ route('register.verify.submit') }}"
              @submit="if (submitting) { $event.preventDefault(); return; } submitting = true"
              class="space-y-4">
            @csrf

            <div>
                <label for="otp" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                    Kode OTP 6 Digit <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="text"
                       id="otp"
                       name="otp"
                       value="{{ old('otp') }}"
                       required
                       autofocus
                       inputmode="numeric"
                       autocomplete="one-time-code"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       placeholder="••••••"
                       @error('otp') aria-invalid="true" aria-describedby="otp-error" @enderror
                       class="w-full min-h-12 px-4 py-3 rounded-input bg-surface text-center font-heading text-2xl font-bold tracking-[0.5em] text-coffee-950 placeholder:text-ink-secondary/60 placeholder:tracking-[0.35em] border transition-colors motion-reduce:transition-none focus:outline-none focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800 tabular-nums @error('otp') border-danger @else border-coffee-800/50 @enderror">
                @error('otp')
                    <p id="otp-error" role="alert" class="text-danger text-xs font-medium mt-1.5">{{ $message }}</p>
                @else
                    <p class="text-xs text-ink-secondary mt-1.5 leading-relaxed">
                        Kode berlaku selama {{ $expireMinutes }} menit. Periksa folder Spam/Promosi jika belum masuk ke kotak masuk.
                    </p>
                @enderror
            </div>

            <button type="submit"
                    :disabled="submitting"
                    class="w-full min-h-11 py-3 px-6 rounded-input bg-coffee-800 text-surface font-body text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center gap-2">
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
                <span x-text="submitting ? 'Memverifikasi...' : 'Verifikasi & Aktifkan Akun'">Verifikasi &amp; Aktifkan Akun</span>
            </button>
        </form>

        <div class="pt-3 border-t border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <form method="POST"
                  action="{{ route('register.resend_otp') }}"
                  @submit="if (cooldown > 0 || resending) { $event.preventDefault(); return; } resending = true">
                @csrf
                <button type="submit"
                        :disabled="cooldown > 0 || resending"
                        class="min-h-11 inline-flex items-center font-semibold text-coffee-800 hover:text-coffee-950 hover:underline underline-offset-4 disabled:opacity-50 disabled:no-underline transition-colors">
                    <span x-show="cooldown > 0" x-text="'Kirim ulang kode dalam ' + cooldown + ' detik'"></span>
                    <span x-cloak x-show="cooldown === 0" x-text="resending ? 'Mengirim ulang...' : 'Kirim Ulang Kode OTP'">Kirim Ulang Kode OTP</span>
                </button>
            </form>

            <a href="{{ route('register') }}" class="min-h-11 inline-flex items-center font-medium text-ink-secondary hover:text-coffee-950 hover:underline underline-offset-4">
                Ganti alamat email
            </a>
        </div>
    </div>
</x-auth-split-layout>
