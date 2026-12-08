<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title ?? 'Panel Admin - JelangPulang' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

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
          editProfileModal: {{ (old('_admin_profile_form') === 'profile' && $errors->any()) ? 'true' : 'false' }},
          editPasswordModal: {{ (old('_admin_profile_form') === 'password' && $errors->any()) ? 'true' : 'false' }},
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

    <aside id="admin-sidebar"
           aria-label="Sidebar admin"
           :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed left-0 top-0 h-full w-64 bg-surface z-50 flex flex-col justify-between border-r border-beige-200 transition-transform duration-200 motion-reduce:transition-none lg:transition-none print:hidden">
        <div class="flex flex-col overflow-y-auto">
            <div class="h-16 px-5 flex items-center justify-between gap-2 border-b border-beige-200 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center min-h-11 rounded-lg">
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

            <div class="px-4 py-4 space-y-5">
                <div>
                    <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Utama</p>
                    <nav aria-label="Menu utama admin" class="flex flex-col gap-1.5">
                        <a href="{{ route('admin.dashboard') }}"
                           @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="7" height="9" x="3" y="3" rx="1" />
                                <rect width="7" height="5" x="14" y="3" rx="1" />
                                <rect width="7" height="9" x="14" y="12" rx="1" />
                                <rect width="7" height="5" x="3" y="16" rx="1" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </nav>
                </div>

                <div class="pt-4 border-t border-beige-200">
                    <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Katalog &amp; Inventaris</p>
                    <nav aria-label="Menu katalog dan inventaris" class="flex flex-col gap-1.5">
                        <a href="{{ route('admin.categories') }}"
                           @if(request()->routeIs('admin.categories*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.categories*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 6h16" />
                                <path d="M4 12h16" />
                                <path d="M4 18h10" />
                            </svg>
                            <span>Kategori Menu</span>
                        </a>

                        <a href="{{ route('admin.products') }}"
                           @if(request()->routeIs('admin.products*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.products*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                                <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                                <line x1="6" x2="6" y1="2" y2="4" />
                                <line x1="10" x2="10" y1="2" y2="4" />
                                <line x1="14" x2="14" y1="2" y2="4" />
                            </svg>
                            <span>Produk &amp; Resep</span>
                        </a>

                        <a href="{{ route('admin.stock_items') }}"
                           @if(request()->routeIs('admin.stock_items*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.stock_items*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m7.5 4.27 9 5.15" />
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                            <span>Stok Bahan &amp; Cup</span>
                        </a>

                        <a href="{{ route('admin.restocks') }}"
                           @if(request()->routeIs('admin.restocks*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.restocks*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v12" />
                                <path d="m8 11 4 4 4-4" />
                                <path d="M8 5H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4" />
                            </svg>
                            <span>Restock Pembelian</span>
                        </a>

                        <a href="{{ route('admin.opname') }}"
                           @if(request()->routeIs('admin.opname*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.opname*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 11l3 3L22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg>
                            <span>Stock Opname</span>
                        </a>

                        <a href="{{ route('admin.stock_movements') }}"
                           @if(request()->routeIs('admin.stock_movements*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.stock_movements*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                                <path d="M12 7v5l4 2" />
                            </svg>
                            <span>Jurnal Mutasi Stok</span>
                        </a>
                    </nav>
                </div>

                <div class="pt-4 border-t border-beige-200">
                    <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Transaksi &amp; Kontrol</p>
                    <nav aria-label="Menu transaksi dan refund" class="flex flex-col gap-1.5">
                        <a href="{{ route('admin.orders') }}"
                           @if(request()->routeIs('admin.orders*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.orders*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M8 7h8" />
                                <path d="M8 11h8" />
                                <path d="M8 15h5" />
                            </svg>
                            <span>Pesanan &amp; Refund</span>
                        </a>
                    </nav>
                </div>

                <div class="pt-4 border-t border-beige-200">
                    <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Laporan</p>
                    <nav aria-label="Menu laporan" class="flex flex-col gap-1.5">
                        <a href="{{ route('admin.reports.sales') }}"
                           @if(request()->routeIs('admin.reports.sales*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.reports.sales*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3v18h18" />
                                <path d="m19 9-5 5-4-4-3 3" />
                            </svg>
                            <span>Laporan Penjualan</span>
                        </a>

                        <a href="{{ route('admin.reports.stock') }}"
                           @if(request()->routeIs('admin.reports.stock*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.reports.stock*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <path d="M3 9h18" />
                                <path d="M9 21V9" />
                            </svg>
                            <span>Laporan Stok Periodik</span>
                        </a>
                    </nav>
                </div>

                <div class="pt-4 border-t border-beige-200">
                    <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Sistem &amp; Akses</p>
                    <nav aria-label="Menu sistem dan pengaturan" class="flex flex-col gap-1.5">
                        <a href="{{ route('admin.users') }}"
                           @if(request()->routeIs('admin.users*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.users*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>Akun Pengguna</span>
                        </a>

                        <a href="{{ route('admin.settings') }}"
                           @if(request()->routeIs('admin.settings*')) aria-current="page" @endif
                           class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('admin.settings*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>Pengaturan Toko</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64 flex flex-col flex-1 min-h-screen min-w-0 print:pl-0">
        <header class="h-16 bg-surface border-b border-beige-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between lg:justify-end gap-3 sticky top-0 z-30 print:hidden">
            <button type="button"
                    @click="mobileMenuOpen = true"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="admin-sidebar"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden min-h-11 min-w-11 rounded-full inline-flex items-center justify-center bg-cream-100 text-coffee-950 hover:bg-beige-200 transition-colors shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
            </button>

            @php
                $adminNotifSummary = app(\App\Services\AdminNotificationService::class)->summary();
            @endphp

            <div class="flex items-center gap-2 sm:gap-3">
                <div x-data="{
                        open: false,
                        tab: 'actions',
                        count: {{ $adminNotifSummary['count'] }},
                        version: @js($adminNotifSummary['version']),
                        items: @js($adminNotifSummary['items']),
                        activityItems: @js($adminNotifSummary['activity_items']),
                        pollUrl: @js(route('admin.api_notifications')),
                        timer: null,

                        init() {
                            this.timer = setInterval(() => this.refresh(), 20000);
                        },

                        async refresh() {
                            if (document.hidden) return;
                            try {
                                const res = await fetch(this.pollUrl + '?version=' + encodeURIComponent(this.version), {
                                    headers: { 'Accept': 'application/json' }
                                });
                                if (!res.ok) return;
                                const data = await res.json();
                                this.count = data.count ?? 0;
                                this.version = data.version || this.version;
                                if (data.changed) {
                                    this.items = data.items || [];
                                    this.activityItems = data.activity_items || [];
                                }
                            } catch (e) {
                                // Abaikan galat jaringan sementara saat polling
                            }
                        }
                     }"
                     @keydown.escape.window="open = false"
                     @click.away="open = false"
                     class="relative">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-haspopup="true"
                            :aria-label="'Notifikasi admin (' + count + ' perlu tindakan)'"
                            aria-label="Notifikasi admin ({{ $adminNotifSummary['count'] }} perlu tindakan)"
                            class="min-h-11 min-w-11 rounded-full hover:bg-cream-100 active:bg-beige-200 transition-colors inline-flex items-center justify-center text-coffee-800">
                        <span class="relative w-8 h-8 rounded-full bg-cream-100 inline-flex items-center justify-center">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                            </svg>
                            <span @if($adminNotifSummary['count'] === 0) x-cloak @endif
                                  x-show="count > 0"
                                  x-text="count > 99 ? '99+' : count"
                                  class="absolute -top-1 -right-1 min-w-4 h-4 px-1 rounded-full bg-danger text-surface text-[10px] font-semibold inline-flex items-center justify-center tabular-nums leading-none">
                                {{ $adminNotifSummary['count'] > 99 ? '99+' : $adminNotifSummary['count'] }}
                            </span>
                        </span>
                    </button>

                    <div x-cloak
                         x-show="open"
                         class="absolute right-0 mt-2 w-80 sm:w-96 max-w-[calc(100vw-2rem)] rounded-card bg-surface shadow-dropdown border border-beige-200 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-beige-200 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-heading text-xs font-semibold text-coffee-950">Notifikasi Admin</span>
                                <button type="button" @click="refresh()" class="text-[11px] font-semibold text-coffee-800 hover:underline">
                                    Segarkan
                                </button>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        @click="tab = 'actions'"
                                        class="flex-1 min-h-9 px-3 rounded-full text-[11px] font-semibold transition-colors tabular-nums"
                                        :class="tab === 'actions' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200'">
                                    Perlu Tindakan (<span x-text="count"></span>)
                                </button>
                                <button type="button"
                                        @click="tab = 'activity'"
                                        class="flex-1 min-h-9 px-3 rounded-full text-[11px] font-semibold transition-colors tabular-nums"
                                        :class="tab === 'activity' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200'">
                                    Info Aktivitas (<span x-text="activityItems.length"></span>)
                                </button>
                            </div>
                        </div>

                        <div x-show="tab === 'actions'" class="max-h-80 overflow-y-auto divide-y divide-beige-200">
                            <template x-if="items.length === 0">
                                <p class="px-4 py-6 text-xs text-center text-ink-secondary">
                                    Semua operasional terkendali. Tidak ada notifikasi yang perlu ditindaklanjuti.
                                </p>
                            </template>

                            <template x-for="item in items" :key="item.key">
                                <a :href="item.url" class="block px-4 py-3 hover:bg-cream-100 transition-colors">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                              :class="item.severity === 'danger' ? 'bg-danger text-surface' : 'bg-warning text-ink'"
                                              x-text="item.badge"></span>
                                    </div>
                                    <p class="text-xs font-semibold text-ink mt-1.5 truncate" x-text="item.title"></p>
                                    <p class="text-[11px] text-ink-secondary mt-0.5 line-clamp-2" x-text="item.detail"></p>
                                </a>
                            </template>
                        </div>

                        <div x-show="tab === 'activity'" class="max-h-80 overflow-y-auto divide-y divide-beige-200">
                            <template x-if="activityItems.length === 0">
                                <p class="px-4 py-6 text-xs text-center text-ink-secondary">
                                    Belum ada aktivitas kritis dalam 24 jam terakhir.
                                </p>
                            </template>

                            <template x-for="act in activityItems" :key="act.id">
                                <a :href="act.url" class="block px-4 py-3 hover:bg-cream-100 transition-colors">
                                    <p class="text-xs font-semibold text-ink truncate" x-text="act.title"></p>
                                    <div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-ink-secondary">
                                        <span x-text="'Oleh ' + act.actor"></span>
                                        <span x-text="act.time_human"></span>
                                    </div>
                                </a>
                            </template>
                        </div>

                        <div class="p-2.5 border-t border-beige-200 bg-cream-100/60">
                            <a href="{{ route('admin.stock_items', ['alert' => 'low']) }}"
                               class="min-h-11 w-full inline-flex items-center justify-center rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                                Cek Item Stok Menipis
                            </a>
                        </div>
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
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <span class="text-xs font-semibold text-ink hidden md:inline-block max-w-[140px] truncate">{{ auth()->user()->name }}</span>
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
                        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="min-h-11 min-w-11 -mr-1.5 inline-flex items-center justify-center rounded-full hover:bg-coffee-950/15 transition-colors shrink-0">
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
                        <button type="button" @click="show = false" aria-label="Tutup pesan galat" class="min-h-11 min-w-11 -mr-1.5 inline-flex items-center justify-center rounded-full hover:bg-coffee-950/15 transition-colors shrink-0">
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
         aria-labelledby="admin-profile-modal-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
        <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-8 shadow-modal border border-beige-200 space-y-5" @click.away="editProfileModal = false">
            <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                <h2 id="admin-profile-modal-title" class="font-heading text-lg font-semibold text-coffee-950">Edit Profil Admin</h2>
                <button type="button" @click="editProfileModal = false" aria-label="Tutup modal edit profil" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_admin_profile_form" value="profile">

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="admin_modal_name">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="admin_modal_name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="admin_modal_email">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" id="admin_modal_email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="admin_modal_phone">Nomor Telepon / WhatsApp</label>
                    <input type="text" id="admin_modal_phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                    <button type="button" @click="editProfileModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                    <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div x-cloak
         x-show="editPasswordModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="admin-password-modal-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
        <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-8 shadow-modal border border-beige-200 space-y-5" @click.away="editPasswordModal = false">
            <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                <h2 id="admin-password-modal-title" class="font-heading text-lg font-semibold text-coffee-950">Ganti Kata Sandi</h2>
                <button type="button" @click="editPasswordModal = false" aria-label="Tutup modal ganti sandi" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('customer.profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_admin_profile_form" value="password">

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="admin_modal_current_password">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                    <input type="password" id="admin_modal_current_password" name="current_password" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('current_password')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="admin_modal_password">Kata Sandi Baru <span class="text-danger">*</span></label>
                    <input type="password" id="admin_modal_password" name="password" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    @error('password')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-ink mb-1.5" for="admin_modal_password_confirmation">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                    <input type="password" id="admin_modal_password_confirmation" name="password_confirmation" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                    <button type="button" @click="editPasswordModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                    <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Perbarui Sandi</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
