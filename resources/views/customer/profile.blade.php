<x-customer-layout>
    <x-slot:title>Dashboard Akun Saya - JelangPulang</x-slot:title>

    <div x-data="{
            editProfileModal: {{ ($errors->has('name') || $errors->has('email') || $errors->has('phone') || request('modal') === 'profile') ? 'true' : 'false' }},
            editPasswordModal: {{ ($errors->has('current_password') || $errors->has('password') || request('modal') === 'password') ? 'true' : 'false' }}
         }"
         @keydown.escape.window="editProfileModal = false; editPasswordModal = false"
         class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">

        @if($errors->any())
            <div role="alert" class="p-4 rounded-card bg-danger text-surface flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div class="text-sm space-y-1">
                    <p class="font-semibold">Perubahan akun belum dapat disimpan</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section aria-label="Ringkasan akun pelanggan" class="bg-surface rounded-card p-6 sm:p-8 shadow-card border border-beige-200 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-coffee-800 text-surface flex items-center justify-center font-heading font-bold text-2xl sm:text-3xl shrink-0 border border-beige-200">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="space-y-1.5 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 leading-tight">{{ $user->name }}</h1>
                        <span class="px-2.5 py-0.5 rounded-full bg-beige-200 text-coffee-950 text-xs font-medium">
                            Pelanggan JelangPulang
                        </span>
                    </div>
                    <p class="text-xs text-ink-secondary flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0 text-coffee-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <span>{{ $user->email }}</span>
                        </span>
                        @if($user->phone)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0 text-coffee-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                                <span class="tabular-nums">{{ $user->phone }}</span>
                            </span>
                        @endif
                        <span aria-hidden="true">&bull;</span>
                        <span>Bergabung sejak {{ $user->created_at->isoFormat('MMMM Y') }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button type="button"
                        @click="editProfileModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none text-xs font-semibold inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Edit Profil</span>
                </button>
                <button type="button"
                        @click="editPasswordModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none text-xs font-semibold inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <span>Ganti Kata Sandi</span>
                </button>
                <a href="{{ route('order.history') }}"
                   class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none text-xs font-semibold inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                        <path d="M8 7h8" />
                        <path d="M8 11h8" />
                        <path d="M8 15h5" />
                    </svg>
                    <span>Riwayat Pesanan</span>
                </a>
            </div>
        </section>

        @if($activeOrders->isNotEmpty())
            <section aria-labelledby="active-orders-heading" class="bg-beige-200/60 border border-beige-300 rounded-card p-5 sm:p-6 shadow-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="active-orders-heading" class="font-heading font-semibold text-base sm:text-lg text-coffee-950 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-coffee-800 shrink-0" aria-hidden="true"></span>
                        <span>Pesanan Aktif Sedang Berjalan ({{ $activeOrders->count() }})</span>
                    </h2>
                    <span class="text-xs font-medium text-ink-secondary">Status terkini</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($activeOrders as $act)
                        <div class="bg-surface rounded-card p-4 border border-beige-200 flex items-center justify-between gap-3">
                            <div class="min-w-0 space-y-1">
                                <span class="font-heading font-semibold text-coffee-950 text-base block tabular-nums">{{ $act->order_no }}</span>
                                <p class="text-xs text-ink-secondary tabular-nums">
                                    {{ $act->created_at->diffForHumans() }} &bull; Rp {{ number_format($act->total, 0, ',', '.') }}
                                </p>
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $act->status === 'diproses' ? 'bg-coffee-800 text-surface' : 'bg-beige-200 text-coffee-950' }}">
                                    {{ $act->status === 'diproses' ? 'Sedang Diracik Barista' : 'Menunggu Verifikasi' }}
                                </span>
                            </div>
                            <a href="{{ route('order.status', $act->order_no) }}"
                               class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none inline-flex items-center justify-center shrink-0">
                                Pantau
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section aria-label="Ringkasan belanja pelanggan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-surface rounded-card p-6 shadow-card border border-beige-200 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Total Belanja</span>
                    <svg class="w-5 h-5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="12" x="2" y="6" rx="2" />
                        <circle cx="12" cy="12" r="2" />
                        <path d="M6 12h.01M18 12h.01" />
                    </svg>
                </div>
                <div class="mt-4">
                    <span class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 block leading-tight tabular-nums">
                        Rp {{ number_format($totalSpending, 0, ',', '.') }}
                    </span>
                    <p class="text-xs text-ink-secondary mt-1.5">Sepanjang waktu di JelangPulang</p>
                </div>
            </div>

            <div class="bg-surface rounded-card p-6 shadow-card border border-beige-200 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Jumlah Pesanan</span>
                    <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                        <path d="M8 7h8" />
                        <path d="M8 11h8" />
                        <path d="M8 15h5" />
                    </svg>
                </div>
                <div class="mt-4">
                    <span class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 block leading-tight tabular-nums">
                        {{ $totalOrders }} Kali
                    </span>
                    <p class="text-xs text-ink-secondary mt-1.5 tabular-nums">{{ $completedOrders }} pesanan selesai dinikmati</p>
                </div>
            </div>

            <div class="bg-surface rounded-card p-6 shadow-card border border-beige-200 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Menu Favorit Anda</span>
                    <svg class="w-5 h-5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <span class="font-heading text-xl font-semibold text-coffee-950 block leading-snug truncate">
                        {{ $favoriteItem->product_name ?? 'Belum ada data' }}
                    </span>
                    <p class="text-xs text-ink-secondary mt-1.5">
                        @if($favoriteItem)
                            <span class="tabular-nums">Telah dipesan {{ $favoriteItem->total_qty }} porsi</span>
                        @else
                            Mulai pesan kopi pertama Anda
                        @endif
                    </p>
                </div>
            </div>

            <div class="bg-surface rounded-card p-6 shadow-card border border-beige-200 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Status Akun</span>
                    <svg class="w-5 h-5 text-success shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div class="mt-4">
                    <span class="font-heading text-xl sm:text-2xl font-bold text-success block leading-tight">
                        Aktif Terverifikasi
                    </span>
                    <p class="text-xs text-ink-secondary mt-1.5">Akses penuh pesan mandiri dan riwayat</p>
                </div>
            </div>
        </section>

        <section aria-labelledby="recent-orders-heading" class="bg-surface rounded-card p-6 sm:p-8 shadow-card border border-beige-200 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 id="recent-orders-heading" class="font-heading text-xl font-semibold text-coffee-950">Pesanan Terakhir Anda</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">Tiga transaksi terbaru yang Anda lakukan di kedai.</p>
                </div>
                <a href="{{ route('order.history') }}"
                   class="min-h-11 px-3 inline-flex items-center gap-1 rounded-full text-xs font-semibold text-coffee-800 hover:bg-cream-100 transition-colors motion-reduce:transition-none shrink-0">
                    <span>Lihat Semua</span>
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="py-8 text-center space-y-3">
                    <p class="text-xs text-ink-secondary">
                        Belum ada riwayat pesanan. Mulai pesan kopi pertama Anda hari ini.
                    </p>
                    <a href="{{ route('catalog.index') }}"
                       class="min-h-11 inline-flex items-center justify-center px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                        Lihat Katalog Menu
                    </a>
                </div>
            @else
                <div class="divide-y divide-beige-200">
                    @foreach($recentOrders as $rec)
                        @php
                            $recMainItems = $rec->items->whereNull('parent_id');
                            $recDisplayItems = $recMainItems->isNotEmpty() ? $recMainItems : $rec->items;
                        @endphp
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="min-w-0 space-y-0.5">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                    <span class="font-heading font-semibold text-coffee-950 text-sm tabular-nums">{{ $rec->order_no }}</span>
                                    <span class="text-ink-secondary tabular-nums">&bull; {{ $rec->created_at->isoFormat('D MMM Y, HH:mm') }} WIB</span>
                                </div>
                                <p class="text-ink-secondary leading-relaxed">
                                    {{ $recDisplayItems->pluck('product_name')->implode(', ') }}
                                </p>
                            </div>
                            <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 sm:gap-0.5 shrink-0">
                                <span class="font-body font-semibold text-sm text-coffee-800 tabular-nums">Rp {{ number_format($rec->total, 0, ',', '.') }}</span>
                                <a href="{{ route('order.status', $rec->order_no) }}"
                                   class="min-h-11 inline-flex items-center text-xs text-coffee-800 hover:text-coffee-950 hover:underline font-semibold">
                                    Detail Pesanan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div x-cloak
             x-show="editProfileModal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="edit-profile-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-8 shadow-modal border border-beige-200 space-y-5"
                 @click.away="editProfileModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div class="flex items-center gap-2 text-coffee-950">
                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <h2 id="edit-profile-modal-title" class="font-heading text-xl font-semibold">Edit Informasi Akun</h2>
                    </div>
                    <button type="button"
                            @click="editProfileModal = false"
                            aria-label="Tutup dialog edit profil"
                            class="w-11 h-11 -mr-2 rounded-full inline-flex items-center justify-center text-ink-secondary hover:text-coffee-950 hover:bg-cream-100 transition-colors motion-reduce:transition-none">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                @if($errors->has('name') || $errors->has('email') || $errors->has('phone'))
                    <div role="alert" class="p-3 rounded-card bg-danger text-surface text-xs space-y-1">
                        <p class="font-semibold">Periksa kembali data profil Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach(['name', 'email', 'phone'] as $field)
                                @error($field)
                                    <li>{{ $message }}</li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.profile.update') }}"
                      method="POST"
                      x-data="{ submitting: false }"
                      @submit="submitting = true"
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-coffee-950 mb-1.5" for="modal_name">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="modal_name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="min-h-11 w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                        @error('name')
                            <p class="text-danger text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-coffee-950 mb-1.5" for="modal_email">
                            Alamat Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               id="modal_email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="min-h-11 w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                        @error('email')
                            <p class="text-danger text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-coffee-950 mb-1.5" for="modal_phone">
                            Nomor WhatsApp / Telepon
                        </label>
                        <input type="text"
                               id="modal_phone"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="Contoh: 081234567890"
                               class="min-h-11 w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                        @error('phone')
                            <p class="text-danger text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-beige-200">
                        <button type="button"
                                @click="editProfileModal = false"
                                class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="submitting"
                                class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center">
                            <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-cloak
             x-show="editPasswordModal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="edit-password-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-8 shadow-modal border border-beige-200 space-y-5"
                 @click.away="editPasswordModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div class="flex items-center gap-2 text-coffee-950">
                        <svg class="w-5 h-5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <h2 id="edit-password-modal-title" class="font-heading text-xl font-semibold">Ganti Kata Sandi</h2>
                    </div>
                    <button type="button"
                            @click="editPasswordModal = false"
                            aria-label="Tutup dialog ganti kata sandi"
                            class="w-11 h-11 -mr-2 rounded-full inline-flex items-center justify-center text-ink-secondary hover:text-coffee-950 hover:bg-cream-100 transition-colors motion-reduce:transition-none">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                @if($errors->has('current_password') || $errors->has('password'))
                    <div role="alert" class="p-3 rounded-card bg-danger text-surface text-xs space-y-1">
                        <p class="font-semibold">Kata sandi belum dapat diperbarui:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach(['current_password', 'password'] as $field)
                                @error($field)
                                    <li>{{ $message }}</li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.profile.password') }}"
                      method="POST"
                      x-data="{ submitting: false }"
                      @submit="submitting = true"
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-coffee-950 mb-1.5" for="modal_current_password">
                            Kata Sandi Saat Ini <span class="text-danger">*</span>
                        </label>
                        <input type="password"
                               id="modal_current_password"
                               name="current_password"
                               required
                               placeholder="Masukkan kata sandi lama Anda"
                               class="min-h-11 w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                        @error('current_password')
                            <p class="text-danger text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-coffee-950 mb-1.5" for="modal_password">
                            Kata Sandi Baru <span class="text-danger">*</span>
                        </label>
                        <input type="password"
                               id="modal_password"
                               name="password"
                               required
                               placeholder="Minimal 6 karakter"
                               class="min-h-11 w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                        @error('password')
                            <p class="text-danger text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-coffee-950 mb-1.5" for="modal_password_confirmation">
                            Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                        </label>
                        <input type="password"
                               id="modal_password_confirmation"
                               name="password_confirmation"
                               required
                               placeholder="Ulangi kata sandi baru"
                               class="min-h-11 w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-beige-200">
                        <button type="button"
                                @click="editPasswordModal = false"
                                class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="submitting"
                                class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none inline-flex items-center justify-center">
                            <span x-text="submitting ? 'Memperbarui...' : 'Perbarui Kata Sandi'">Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-customer-layout>
