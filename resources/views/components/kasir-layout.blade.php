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
           class="fixed left-0 top-0 h-full w-72 bg-surface z-50 flex flex-col justify-between border-r border-beige-200 shadow-card transition-transform duration-200 motion-reduce:transition-none lg:transition-none print:hidden">
        <div class="flex flex-col overflow-y-auto">
            <div class="p-5 flex flex-col gap-3 border-b border-beige-200">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('kasir.antrean') }}" class="inline-flex items-center min-h-11 rounded-lg">
                        <img src="{{ asset('images/logo.png') }}" alt="JelangPulang" width="888" height="248" class="h-9 w-auto object-contain">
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

                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                        <span>Buka · Kasir Aktif</span>
                    </span>
                    <span class="text-xs text-ink-secondary inline-flex items-center gap-1 tabular-nums">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>15:00 - 22:30</span>
                    </span>
                </div>
            </div>

            <div class="px-4 py-4">
                <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Menu Operasional</p>
                <nav aria-label="Menu operasional kasir" class="flex flex-col gap-1.5">
                    @php
                        $waitingCount = \App\Models\Order::where('status', 'menunggu_verifikasi')->count();
                    @endphp
                    <a href="{{ route('kasir.antrean') }}"
                       @if(request()->routeIs('kasir.antrean*')) aria-current="page" @endif
                       class="min-h-11 flex items-center justify-between px-3 py-2.5 rounded-input transition-colors text-sm {{ request()->routeIs('kasir.antrean*') ? 'bg-coffee-800 text-surface font-semibold shadow-card' : 'text-ink-secondary font-medium hover:bg-cream-100 hover:text-coffee-950' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M8 7h8" />
                                <path d="M8 11h8" />
                                <path d="M8 15h5" />
                            </svg>
                            <span>Antrean Pesanan</span>
                        </span>
                        @if($waitingCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold tabular-nums {{ request()->routeIs('kasir.antrean*') ? 'bg-surface text-danger' : 'bg-danger text-surface' }}">
                                {{ $waitingCount }} Baru
                            </span>
                        @endif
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

                    @if(auth()->user()->isAdmin())
                        <div class="pt-4 mt-2 border-t border-beige-200">
                            <p class="px-3 mb-2 text-xs font-semibold text-ink-secondary">Akses Admin</p>
                            <a href="{{ route('admin.dashboard') }}"
                               class="min-h-11 flex items-center gap-2.5 px-3 py-2.5 rounded-input transition-colors font-medium text-sm text-coffee-800 hover:bg-cream-100">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                                <span>Panel Admin</span>
                            </a>
                        </div>
                    @endif
                </nav>
            </div>
        </div>

        <div class="p-4 bg-cream-100 border-t border-beige-200">
            <div class="flex items-center gap-3 px-2">
                <div class="w-10 h-10 rounded-full bg-coffee-800 text-surface flex items-center justify-center font-heading font-semibold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'K', 0, 1)) }}
                </div>
                <div class="flex flex-col flex-1 min-w-0">
                    <span class="font-semibold text-sm text-coffee-950 truncate">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-ink-secondary capitalize">{{ auth()->user()->role }} · JelangPulang</span>
                </div>
            </div>
        </div>
    </aside>

    <div class="lg:pl-72 flex flex-col flex-1 min-h-screen min-w-0 print:pl-0">
        <header class="h-16 bg-surface border-b border-beige-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-30 print:hidden">
            <div class="flex items-center gap-3 min-w-0">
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

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 truncate">
                    <span class="w-2 h-2 rounded-full bg-success shrink-0" aria-hidden="true"></span>
                    <span class="truncate">Live POS &amp; Antrean Meja</span>
                </div>

                <div class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-cream-100 border border-beige-200 text-xs text-ink-secondary shrink-0">
                    <svg class="w-4 h-4 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <rect width="12" height="8" x="6" y="14" />
                    </svg>
                    <span>Printer Thermal 58mm Siap</span>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-coffee-950" id="live-clock">
                        {{ now()->isoFormat('dddd, D MMM Y') }}
                    </p>
                    <p class="text-xs text-ink-secondary">
                        Sistem Kasir v1.0
                    </p>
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
            <div class="px-4 sm:px-6 lg:px-8 pt-4 space-y-2 print:hidden">
                @if(session('success'))
                    <div role="status" class="px-4 py-2.5 rounded-card bg-surface border border-success/40 text-ink flex items-center justify-between gap-3 text-sm shadow-card">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-success shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button"
                                onclick="this.parentElement.remove()"
                                aria-label="Tutup notifikasi"
                                class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="px-4 py-2.5 rounded-card bg-surface border border-danger/40 text-ink flex items-center justify-between gap-3 text-sm shadow-card">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-danger shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button"
                                onclick="this.parentElement.remove()"
                                aria-label="Tutup pesan galat"
                                class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

    @stack('scripts')
</body>
</html>
