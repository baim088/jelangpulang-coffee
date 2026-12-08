<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title ?? 'Kasir JelangPulang' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream-100 font-body text-ink antialiased flex min-h-screen"
      x-data="{
          mobileMenuOpen: false,
          editProfileModal: {{ ($errors->has('name') || $errors->has('email') || $errors->has('phone')) ? 'true' : 'false' }},
          editPasswordModal: {{ ($errors->has('current_password') || $errors->has('password')) ? 'true' : 'false' }},
          profileDropdown: false
      }"
      @keydown.escape.window="mobileMenuOpen = false; profileDropdown = false; editProfileModal = false; editPasswordModal = false">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-full focus:bg-coffee-800 focus:text-surface focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    <div x-cloak
         x-show="mobileMenuOpen"
         @click="mobileMenuOpen = false"
         aria-hidden="true"
         class="fixed inset-0 z-40 bg-coffee-950/50 lg:hidden print:hidden"></div>

    <aside id="kasir-sidebar"
           aria-label="Sidebar kasir"
           :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed left-0 top-0 h-full w-64 bg-surface z-50 flex flex-col justify-between border-r border-beige-200 transition-transform duration-200 motion-reduce:transition-none lg:transition-none print:hidden">
        <div class="flex flex-col overflow-y-auto">
            <div class="h-16 px-5 flex items-center justify-between gap-2 border-b border-beige-200 shrink-0">
                <a href="{{ route('kasir.antrean') }}" class="inline-flex items-center min-h-11 rounded-lg">
                    <img src="{{ asset('images/logo.webp') }}" alt="JelangPulang" width="888" height="248" class="h-8 w-auto object-contain">
                </a>
                <button type="button"
                        @click="mobileMenuOpen = false"
                        aria-label="Tutup menu navigasi"
                        class="lg:hidden min-h-11 min-w-11 rounded-full inline-flex items-center justify-center text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-4 py-4">
                <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Menu Operasional</p>
                <nav aria-label="Menu operasional kasir" class="flex flex-col gap-1.5">
                    @php
                        $notifService = app(\App\Services\OrderService::class);
                        $notifState = $notifService->waitingNotificationState();
                        $notifOrders = $notifState['waiting_count'] > 0 ? $notifService->waitingNotificationOrders() : [];
                    @endphp
                    <a href="{{ route('kasir.antrean') }}"
                       @if(request()->routeIs('kasir.antrean*')) aria-current="page" @endif
                       class="min-h-11 flex items-center justify-between gap-2 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('kasir.antrean*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M8 7h8" />
                                <path d="M8 11h8" />
                                <path d="M8 15h5" />
                            </svg>
                            <span class="whitespace-nowrap">Antrean</span>
                        </span>
                        <span x-data="{ waitingCount: {{ $notifState['waiting_count'] }} }"
                              @kasir-notif-updated.window="waitingCount = $event.detail.waiting_count"
                              @if($notifState['waiting_count'] === 0) x-cloak @endif
                              x-show="waitingCount > 0"
                              x-text="waitingCount"
                              class="min-w-6 h-6 px-2 rounded-full inline-flex items-center justify-center text-xs font-semibold tabular-nums shrink-0 {{ request()->routeIs('kasir.antrean*') ? 'bg-surface text-danger' : 'bg-danger text-surface' }}">
                            {{ $notifState['waiting_count'] }}
                        </span>
                    </a>

                    <a href="{{ route('kasir.pos') }}"
                       @if(request()->routeIs('kasir.pos*')) aria-current="page" @endif
                       class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('kasir.pos*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="14" x="3" y="4" rx="2" />
                            <path d="M3 10h18" />
                            <path d="M7 15h2" />
                            <path d="M13 15h4" />
                        </svg>
                        <span>POS / Walk-in</span>
                    </a>

                    <a href="{{ route('kasir.rekap') }}"
                       @if(request()->routeIs('kasir.rekap*')) aria-current="page" @endif
                       class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('kasir.rekap*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="16" height="20" x="4" y="2" rx="2" />
                            <line x1="8" x2="16" y1="6" y2="6" />
                            <line x1="8" x2="16" y1="10" y2="10" />
                            <line x1="8" x2="12" y1="14" y2="14" />
                            <line x1="8" x2="16" y1="18" y2="18" />
                        </svg>
                        <span>Rekap Shift</span>
                    </a>
                </nav>

                @if(auth()->user()->isAdmin())
                    <div class="mt-4 pt-4 border-t border-beige-200">
                        <a href="{{ route('admin.dashboard') }}"
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                            <span>Kembali ke Admin</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </aside>

    <div class="lg:pl-64 flex flex-col flex-1 min-h-screen min-w-0 print:pl-0">
        <header class="h-16 bg-surface border-b border-beige-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between lg:justify-end gap-3 sticky top-0 z-30 print:hidden">
            <button type="button"
                    @click="mobileMenuOpen = true"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="kasir-sidebar"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden min-h-11 min-w-11 rounded-full inline-flex items-center justify-center bg-cream-100 text-coffee-950 hover:bg-beige-200 transition-colors shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
            </button>

            <div class="flex items-center gap-2">
                <div x-data="kasirNotifications(@js([
                        'endpoint' => route('kasir.api_notifications'),
                        'antreanUrl' => route('kasir.antrean'),
                        'version' => $notifState['version'],
                        'waitingCount' => $notifState['waiting_count'],
                        'latestOrderId' => $notifState['latest_order_id'],
                        'orders' => $notifOrders,
                     ]))"
                     @keydown.escape.window="open = false"
                     @click.away="open = false"
                     class="relative">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-haspopup="true"
                            :aria-label="'Notifikasi pesanan masuk (' + waitingCount + ' menunggu)'"
                            aria-label="Notifikasi pesanan masuk ({{ $notifState['waiting_count'] }} menunggu)"
                            class="min-h-11 min-w-11 rounded-full hover:bg-cream-100 active:bg-beige-200 transition-colors motion-reduce:transition-none inline-flex items-center justify-center text-coffee-800">
                        <span class="relative w-8 h-8 rounded-full bg-cream-100 inline-flex items-center justify-center">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                            </svg>
                            <span @if($notifState['waiting_count'] === 0) x-cloak @endif
                                  x-show="waitingCount > 0"
                                  x-text="waitingCount"
                                  class="absolute -top-1 -right-1 min-w-4 h-4 px-1 rounded-full bg-danger text-surface text-[10px] font-semibold inline-flex items-center justify-center tabular-nums leading-none">
                                {{ $notifState['waiting_count'] }}
                            </span>
                        </span>
                    </button>

                    <div x-cloak
                         x-show="open"
                         class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-card bg-surface shadow-dropdown border border-beige-200 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-beige-200 flex items-center justify-between gap-2">
                            <span class="font-heading text-xs font-semibold text-coffee-950">Notifikasi Antrean</span>
                            <button type="button"
                                    @click="toggleSound()"
                                    class="min-h-11 px-3 rounded-full border border-beige-200 bg-cream-100 hover:bg-beige-200 text-xs font-medium text-ink inline-flex items-center gap-1.5 transition-colors">
                                <svg x-show="soundEnabled" class="w-3.5 h-3.5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                                </svg>
                                <svg x-cloak x-show="!soundEnabled" class="w-3.5 h-3.5 text-ink-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                                    <line x1="22" x2="16" y1="9" y2="15" />
                                    <line x1="16" x2="22" y1="9" y2="15" />
                                </svg>
                                <span x-text="soundEnabled ? 'Suara Aktif' : 'Suara Mati'">Suara Mati</span>
                            </button>
                        </div>

                        <div class="max-h-72 overflow-y-auto divide-y divide-beige-200">
                            <template x-if="orders.length === 0">
                                <p class="px-4 py-6 text-xs text-center text-ink-secondary">
                                    Tidak ada pesanan menunggu verifikasi saat ini.
                                </p>
                            </template>

                            <template x-for="item in orders" :key="item.id">
                                <a :href="antreanUrl + '?status=menunggu_verifikasi&search=' + encodeURIComponent(item.order_no)"
                                   class="block px-4 py-3 hover:bg-cream-100 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-heading text-xs font-semibold text-coffee-950 tabular-nums" x-text="item.order_no"></span>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium"
                                              :class="item.has_proof ? 'bg-cream-100 text-success border border-success/40' : 'bg-beige-200 text-coffee-950'"
                                              x-text="item.has_proof ? 'Bukti Siap' : 'Belum Unggah'"></span>
                                    </div>
                                    <p class="text-xs text-ink mt-1 truncate" x-text="item.customer_name + ' · ' + item.table_no"></p>
                                    <div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-ink-secondary">
                                        <span class="font-semibold text-coffee-800 tabular-nums" x-text="'Rp ' + item.total.toLocaleString('id-ID')"></span>
                                        <span x-text="item.created_at_human"></span>
                                    </div>
                                </a>
                            </template>
                        </div>

                        <div class="p-2.5 border-t border-beige-200 bg-cream-100/60">
                            <a href="{{ route('kasir.antrean', ['status' => 'menunggu_verifikasi']) }}"
                               class="min-h-11 w-full inline-flex items-center justify-center rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                                Lihat Antrean Masuk
                            </a>
                        </div>
                    </div>

                    <div x-cloak
                         x-show="toastOpen"
                         role="status"
                         aria-live="polite"
                         class="fixed top-20 right-4 sm:right-6 z-50 w-[calc(100vw-2rem)] max-w-sm rounded-card bg-coffee-950 text-surface shadow-modal border border-coffee-700/40 p-4 flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-beige-200">Pesanan baru masuk</p>
                            <p class="text-sm font-semibold text-surface mt-0.5 tabular-nums" x-text="toastMessage"></p>
                            <div class="mt-2.5">
                                <a :href="antreanUrl + '?status=menunggu_verifikasi&search=' + encodeURIComponent(toastOrderNo)"
                                   class="min-h-11 inline-flex items-center px-4 py-1.5 rounded-full bg-surface text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">
                                    Cek Pesanan
                                </a>
                            </div>
                        </div>
                        <button type="button"
                                @click="toastOpen = false"
                                aria-label="Tutup notifikasi pesanan"
                                class="min-h-11 min-w-11 -mt-1 -mr-1 rounded-full inline-flex items-center justify-center text-beige-200 hover:bg-coffee-800 hover:text-surface transition-colors shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="relative" @click.away="profileDropdown = false">
                    <button type="button"
                            @click="profileDropdown = !profileDropdown"
                            :aria-expanded="profileDropdown.toString()"
                            aria-haspopup="true"
                            aria-label="Menu akun {{ auth()->user()->name }}"
                            class="min-h-11 min-w-11 flex items-center gap-2 px-2 py-1 rounded-full hover:bg-cream-100 active:bg-beige-200 transition-colors">
                        <span class="w-8 h-8 rounded-full bg-coffee-800 text-surface flex items-center justify-center font-heading font-semibold text-xs shrink-0">
                            {{ strtoupper(substr(auth()->user()->name ?? 'K', 0, 1)) }}
                        </span>
                        <span class="text-xs font-semibold text-ink hidden md:inline-block max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4 text-ink-secondary transition-transform motion-reduce:transition-none" :class="profileDropdown ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div x-cloak
                         x-show="profileDropdown"
                         class="absolute right-0 mt-2 w-60 rounded-card bg-surface shadow-dropdown border border-beige-200 py-2 z-50">
                        <div class="px-4 py-2.5 border-b border-beige-200">
                            <p class="text-xs font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-ink-secondary truncate">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium capitalize bg-beige-200 text-coffee-950">
                                Role: {{ auth()->user()->role }}
                            </span>
                        </div>

                        <div class="py-1">
                            <button type="button"
                                    @click="editProfileModal = true; profileDropdown = false"
                                    class="w-full text-left px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 flex items-center gap-2.5 transition-colors">
                                <svg class="w-4 h-4 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <span>Edit Profil</span>
                            </button>

                            <button type="button"
                                    @click="editPasswordModal = true; profileDropdown = false"
                                    class="w-full text-left px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 flex items-center gap-2.5 transition-colors">
                                <svg class="w-4 h-4 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <span>Ganti Sandi</span>
                            </button>
                        </div>

                        <div class="border-t border-beige-200 pt-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 min-h-11 text-xs font-semibold text-danger hover:bg-cream-100 flex items-center gap-2.5 transition-colors">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <polyline points="16 17 21 12 16 7" />
                                        <line x1="21" x2="9" y1="12" y2="12" />
                                    </svg>
                                    <span>Keluar / Ganti Sesi</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @if(session('success') || session('error'))
            <div class="fixed top-20 right-4 sm:right-6 z-50 w-[calc(100vw-2rem)] max-w-md space-y-2 pointer-events-none print:hidden">
                @if(session('success'))
                    <div x-data="{ show: true }"
                         x-init="setTimeout(() => show = false, 4000)"
                         x-show="show"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         role="status"
                         aria-live="polite"
                         class="p-3.5 pl-4 rounded-card bg-success text-surface shadow-dropdown flex items-center justify-between gap-3 text-sm font-medium pointer-events-auto">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span class="flex-1">{{ session('success') }}</span>
                        </div>
                        <button type="button"
                                @click="show = false"
                                aria-label="Tutup notifikasi"
                                class="min-h-11 min-w-11 -mr-1.5 inline-flex items-center justify-center rounded-full hover:bg-coffee-950/15 transition-colors shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }"
                         x-init="setTimeout(() => show = false, 5000)"
                         x-show="show"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         role="alert"
                         class="p-3.5 pl-4 rounded-card bg-danger text-surface shadow-dropdown flex items-center justify-between gap-3 text-sm font-medium pointer-events-auto">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                            <span class="flex-1">{{ session('error') }}</span>
                        </div>
                        <button type="button"
                                @click="show = false"
                                aria-label="Tutup pesan galat"
                                class="min-h-11 min-w-11 -mr-1.5 inline-flex items-center justify-center rounded-full hover:bg-coffee-950/15 transition-colors shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>
        @endif

        <main id="main-content" class="p-4 sm:p-6 lg:p-8 flex-1 print:p-0">
            {{ $slot }}
        </main>
    </div>

    <div x-cloak
         x-show="editProfileModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="kasir-profile-modal-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-8 shadow-modal border border-beige-200 space-y-5" @click.away="editProfileModal = false">
            <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                <div class="flex items-center gap-2.5 text-coffee-950">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <h2 id="kasir-profile-modal-title" class="font-heading text-lg font-semibold">Edit Informasi Profil Kasir</h2>
                </div>
                <button type="button"
                        @click="editProfileModal = false"
                        aria-label="Tutup modal edit profil"
                        class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('customer.profile.update') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="kasir_modal_name">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="kasir_modal_name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('name')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="kasir_modal_email">
                        Alamat Email <span class="text-danger">*</span>
                    </label>
                    <input type="email" id="kasir_modal_email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('email')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="kasir_modal_phone">
                        Nomor WhatsApp / Telepon
                    </label>
                    <input type="text" id="kasir_modal_phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="Contoh: 081234567890"
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('phone')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-beige-200">
                    <button type="button" @click="editProfileModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="min-h-11 px-5 py-2.5 rounded-full bg-coffee-800 text-surface font-heading text-xs font-semibold hover:bg-coffee-950 disabled:opacity-60 transition-colors">
                        <span x-show="!submitting">Simpan Perubahan</span>
                        <span x-cloak x-show="submitting">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-cloak
         x-show="editPasswordModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="kasir-password-modal-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-8 shadow-modal border border-beige-200 space-y-5" @click.away="editPasswordModal = false">
            <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                <div class="flex items-center gap-2.5 text-coffee-950">
                    <svg class="w-5 h-5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <h2 id="kasir-password-modal-title" class="font-heading text-lg font-semibold">Ganti Sandi Kasir</h2>
                </div>
                <button type="button"
                        @click="editPasswordModal = false"
                        aria-label="Tutup modal ganti sandi"
                        class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('customer.profile.password') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="kasir_current_password">
                        Kata Sandi Saat Ini <span class="text-danger">*</span>
                    </label>
                    <input type="password" id="kasir_current_password" name="current_password" required
                           placeholder="Masukkan kata sandi lama Anda"
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('current_password')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="kasir_new_password">
                        Kata Sandi Baru <span class="text-danger">*</span>
                    </label>
                    <input type="password" id="kasir_new_password" name="password" required
                           placeholder="Minimal 6 karakter"
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('password')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="kasir_new_password_confirmation">
                        Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                    </label>
                    <input type="password" id="kasir_new_password_confirmation" name="password_confirmation" required
                           placeholder="Ulangi kata sandi baru"
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-beige-200">
                    <button type="button" @click="editPasswordModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="min-h-11 px-5 py-2.5 rounded-full bg-coffee-800 text-surface font-heading text-xs font-semibold hover:bg-coffee-950 disabled:opacity-60 transition-colors">
                        <span x-show="!submitting">Perbarui Kata Sandi</span>
                        <span x-cloak x-show="submitting">Memperbarui...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function kasirNotifications(config) {
            return {
                open: false,
                endpoint: config.endpoint,
                antreanUrl: config.antreanUrl,
                version: config.version || '',
                waitingCount: Number(config.waitingCount || 0),
                latestOrderId: Number(config.latestOrderId || 0),
                orders: Array.isArray(config.orders) ? config.orders : [],
                soundEnabled: localStorage.getItem('jp_kasir_sound') === '1',
                toastOpen: false,
                toastMessage: '',
                toastOrderNo: '',
                toastTimer: null,
                pollTimer: null,

                init() {
                    this.pollTimer = setInterval(() => {
                        if (document.visibilityState === 'visible') {
                            this.pollNow();
                        }
                    }, 10000);

                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') {
                            this.pollNow();
                        }
                    });
                },

                toggleSound() {
                    this.soundEnabled = !this.soundEnabled;
                    localStorage.setItem('jp_kasir_sound', this.soundEnabled ? '1' : '0');
                    if (this.soundEnabled) {
                        this.playChime();
                    }
                },

                playChime() {
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return;
                        const ctx = new AudioCtx();
                        const notes = [659.25, 880];
                        notes.forEach((freq, idx) => {
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.type = 'sine';
                            osc.frequency.value = freq;
                            const start = ctx.currentTime + idx * 0.14;
                            gain.gain.setValueAtTime(0.001, start);
                            gain.gain.exponentialRampToValueAtTime(0.12, start + 0.02);
                            gain.gain.exponentialRampToValueAtTime(0.001, start + 0.25);
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.start(start);
                            osc.stop(start + 0.26);
                        });
                    } catch {
                        // Abaikan bila browser belum mengizinkan audio konteks
                    }
                },

                async pollNow() {
                    try {
                        const url = `${this.endpoint}?v=${encodeURIComponent(this.version)}`;
                        const res = await fetch(url, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        if (!res.ok) return;

                        const data = await res.json();
                        if (!data || !data.changed) return;

                        const prevLatestId = this.latestOrderId;
                        this.version = data.v || '';
                        this.waitingCount = Number(data.waiting_count || 0);
                        this.latestOrderId = Number(data.latest_order_id || 0);
                        this.orders = Array.isArray(data.orders) ? data.orders : [];

                        window.dispatchEvent(new CustomEvent('kasir-notif-updated', {
                            detail: { waiting_count: this.waitingCount },
                        }));

                        if (this.latestOrderId > prevLatestId && this.orders.length > 0) {
                            const newest = this.orders[0];
                            this.toastOrderNo = newest.order_no;
                            this.toastMessage = `${newest.order_no} · ${newest.customer_name} (Rp ${Number(newest.total).toLocaleString('id-ID')})`;
                            this.toastOpen = true;
                            clearTimeout(this.toastTimer);
                            this.toastTimer = setTimeout(() => {
                                this.toastOpen = false;
                            }, 6000);

                            if (this.soundEnabled) {
                                this.playChime();
                            }
                        }
                    } catch {
                        // Biarkan polling berikutnya mencoba ulang secara senyap
                    }
                },
            };
        }
    </script>

    @stack('scripts')
</body>
</html>
