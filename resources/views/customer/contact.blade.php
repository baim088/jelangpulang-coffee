<x-customer-layout>
    <x-slot:title>Kontak - JelangPulang Coffee</x-slot:title>

    @php
        $waDigits = preg_replace('/\D+/', '', $storePhone);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
    @endphp

    <section class="w-full bg-cream-100 pt-8 pb-16 lg:pt-12 lg:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl space-y-3">
                <h1 class="font-heading text-4xl sm:text-5xl font-bold text-coffee-950 tracking-tight leading-[1.1]">
                    Hubungi Kami
                </h1>
                <p class="text-base sm:text-lg text-ink-secondary leading-relaxed">
                    Butuh reservasi meja kerja, pemesanan botolan untuk agenda kantor, atau pertanyaan seputar menu? Sampaikan langsung lewat kanal kedai di bawah ini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <aside class="lg:col-span-5 rounded-modal bg-surface border border-beige-200 shadow-card p-6 sm:p-7 space-y-6">
                    <div class="space-y-1">
                        <h2 class="font-heading text-xl font-semibold text-coffee-950">Informasi &amp; Kanal Kedai</h2>
                        <p class="text-sm text-ink-secondary">
                            Terhubung langsung dengan tim kedai selama jam operasional berlangsung.
                        </p>
                    </div>

                    <dl class="space-y-4 text-sm border-t border-beige-200 pt-5">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <div>
                                <dt class="text-xs font-semibold text-coffee-700">Alamat Kedai</dt>
                                <dd class="mt-0.5 text-ink leading-relaxed">{{ $storeAddress }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <div>
                                <dt class="text-xs font-semibold text-coffee-700">Jam Operasional</dt>
                                <dd class="mt-0.5 text-ink">Senin - Minggu: {{ $storeHours }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <div>
                                <dt class="text-xs font-semibold text-coffee-700">WhatsApp &amp; Telepon</dt>
                                <dd class="mt-0.5 text-ink">{{ $storePhone }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect height="16" rx="2" width="20" x="2" y="4" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <div>
                                <dt class="text-xs font-semibold text-coffee-700">Email</dt>
                                <dd class="mt-0.5 text-ink">{{ $storeEmail }}</dd>
                            </div>
                        </div>
                    </dl>

                    <div class="pt-2 border-t border-beige-200 flex flex-wrap gap-2.5">
                        <a href="https://wa.me/{{ $waDigits }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="min-h-11 inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                            Chat WhatsApp
                        </a>
                        <a href="https://www.google.com/maps/search/?api=1&query=-6.244263,106.798033"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="min-h-11 inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-cream-100 border border-beige-300 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                            Google Maps
                        </a>
                    </div>
                </aside>

                <div class="lg:col-span-7 bg-surface rounded-modal p-6 sm:p-8 shadow-card border border-beige-200"
                     x-data="{
                        name: {{ \Illuminate\Support\Js::from(old('name', '')) }},
                        channel: {{ \Illuminate\Support\Js::from(old('channel', '')) }},
                        subject: {{ \Illuminate\Support\Js::from(old('subject', '')) }},
                        message: {{ \Illuminate\Support\Js::from(old('message', '')) }},
                        errorMsg: '',
                        sentChannel: '',
                        lastLink: '',
                        validateInputs() {
                            this.errorMsg = '';
                            if (!this.name.trim() || !this.channel.trim() || !this.subject.trim() || !this.message.trim()) {
                                this.errorMsg = 'Mohon lengkapi nama, kontak Anda, subjek, dan detail pesan terlebih dahulu.';
                                return false;
                            }
                            return true;
                        },
                        submitEmail(formEl) {
                            if (!this.validateInputs()) return;
                            formEl.submit();
                        },
                        sendWhatsapp() {
                            if (!this.validateInputs()) return;
                            const bodyText = 'Halo JelangPulang,\n\nNama: ' + this.name.trim()
                                + '\nKontak: ' + this.channel.trim()
                                + '\nSubjek: ' + this.subject.trim()
                                + '\n\nPesan:\n' + this.message.trim();
                            this.lastLink = 'https://wa.me/{{ $waDigits }}?text=' + encodeURIComponent(bodyText);
                            window.open(this.lastLink, '_blank', 'noopener,noreferrer');
                            this.sentChannel = 'WhatsApp';
                        }
                     }">
                    <div class="mb-6">
                        <h2 class="font-heading text-xl sm:text-2xl font-semibold text-coffee-950 tracking-tight">
                            Susun Pesan untuk Kedai
                        </h2>
                        <p class="text-sm text-ink-secondary mt-1">
                            Isi formulir di bawah ini untuk mengirim pesan langsung via email ke tim kedai atau membuka draf WhatsApp JelangPulang.
                        </p>
                    </div>

                    @if(session('success'))
                        <div role="status" class="mb-5 p-4 rounded-card bg-cream-100 border border-beige-300 text-coffee-950 text-sm flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-success shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error') || $errors->any())
                        <div role="alert" class="mb-5 p-4 rounded-card bg-danger text-surface text-sm flex items-start gap-2.5">
                            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                            <span>{{ session('error') ?? $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="space-y-4" novalidate @submit.prevent="submitEmail($el)">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-body font-semibold text-sm text-coffee-950" for="contact-name">
                                    Nama Lengkap <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <input x-model="name"
                                       id="contact-name"
                                       name="name"
                                       type="text"
                                       required
                                       placeholder="Nama lengkap Anda"
                                       class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-cream-100/70 text-ink text-sm placeholder:text-ink-secondary border border-beige-200 focus:bg-surface focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-body font-semibold text-sm text-coffee-950" for="contact-channel">
                                    Email atau Nomor WhatsApp <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <input x-model="channel"
                                       id="contact-channel"
                                       name="channel"
                                       type="text"
                                       required
                                       placeholder="nama@email.com atau 08xxxxxxxxxx"
                                       class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-cream-100/70 text-ink text-sm placeholder:text-ink-secondary border border-beige-200 focus:bg-surface focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="font-body font-semibold text-sm text-coffee-950" for="contact-subject">
                                Subjek Pesan <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input x-model="subject"
                                   id="contact-subject"
                                   name="subject"
                                   type="text"
                                   required
                                   placeholder="Contoh: Reservasi meja 6 orang untuk Kamis sore"
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-cream-100/70 text-ink text-sm placeholder:text-ink-secondary border border-beige-200 focus:bg-surface focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="font-body font-semibold text-sm text-coffee-950" for="contact-message">
                                Detail Kebutuhan atau Pesan <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <textarea x-model="message"
                                      id="contact-message"
                                      name="message"
                                      rows="4"
                                      required
                                      placeholder="Tuliskan tanggal kunjungan, jumlah porsi, atau pertanyaan Anda..."
                                      class="w-full px-3.5 py-2.5 rounded-input bg-cream-100/70 text-ink text-sm placeholder:text-ink-secondary border border-beige-200 focus:bg-surface focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none resize-y"></textarea>
                        </div>

                        <div x-cloak x-show="errorMsg !== ''" role="alert" class="p-3.5 rounded-card bg-danger text-surface text-sm flex items-center gap-2.5">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                            <span x-text="errorMsg"></span>
                        </div>

                        <div x-cloak x-show="sentChannel !== ''" role="status" class="p-4 rounded-card bg-cream-100 border border-beige-300 text-coffee-950 text-sm flex flex-col gap-1.5">
                            <div class="flex items-center gap-2 font-semibold">
                                <svg class="w-5 h-5 text-success shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                                <span x-text="'Draf pesan disiapkan untuk ' + sentChannel + '.'"></span>
                            </div>
                            <p class="text-xs text-ink-secondary">
                                Jika aplikasi tidak terbuka otomatis,
                                <a :href="lastLink" target="_blank" rel="noopener noreferrer" class="font-semibold text-coffee-800 underline underline-offset-2 hover:text-coffee-950">
                                    klik di sini untuk membuka draf pesan
                                </a>.
                            </p>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p class="text-xs text-ink-secondary leading-relaxed sm:max-w-xs">
                                Pesan email dikirim langsung dari sistem, atau pilih WhatsApp untuk chat cepat.
                            </p>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center sm:justify-end gap-2.5 shrink-0">
                                <button type="submit"
                                        class="min-h-11 px-5 py-2.5 rounded-full bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-beige-200 text-sm font-semibold whitespace-nowrap transition-colors motion-reduce:transition-none">
                                    Kirim via Email
                                </button>
                                <button type="button"
                                        @click="sendWhatsapp()"
                                        class="min-h-11 px-6 py-2.5 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 active:bg-coffee-950 text-sm font-semibold whitespace-nowrap transition-colors motion-reduce:transition-none inline-flex items-center justify-center gap-2">
                                    <span>Kirim via WhatsApp</span>
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m22 2-7 20-4-9-9-4Z" />
                                        <path d="M22 2 11 13" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-customer-layout>
