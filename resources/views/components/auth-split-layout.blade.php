<!DOCTYPE html>
<html lang="id" class="overflow-x-clip">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title ?? 'Masuk - JelangPulang' }}</title>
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
<body class="bg-cream-100 font-body text-ink antialiased min-h-dvh overflow-x-clip flex items-center justify-center px-4 py-6 sm:px-6 lg:py-10">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2.5 focus:rounded-full focus:bg-coffee-800 focus:text-surface focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    <div class="w-full max-w-5xl bg-surface rounded-modal border border-beige-200 shadow-card overflow-hidden grid grid-cols-1 lg:grid-cols-2">
        <div class="flex flex-col justify-between px-5 py-6 sm:px-10 sm:py-8">
            <header class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}"
                   aria-label="JelangPulang - Kembali ke beranda"
                   class="inline-flex items-center min-h-11 rounded-lg">
                    <img src="{{ asset('images/logo.webp') }}"
                         alt="JelangPulang"
                         width="888"
                         height="248"
                         class="h-8 sm:h-9 w-auto object-contain">
                </a>

                <a href="{{ route('home') }}"
                   class="min-h-11 inline-flex items-center gap-1.5 px-3 rounded-full text-xs font-semibold text-ink-secondary hover:text-coffee-950 hover:bg-cream-100 transition-colors motion-reduce:transition-none">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span>Beranda</span>
                </a>
            </header>

            <main id="main-content" class="w-full max-w-md mx-auto my-auto py-6 sm:py-8">
                <div class="text-center mb-6">
                    <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">
                        {{ $heading }}
                    </h1>
                    <p class="text-xs sm:text-sm text-ink-secondary mt-1.5 leading-relaxed">
                        {{ $subheading }}
                    </p>
                </div>

                @if(session('error'))
                    <div role="alert" class="mb-5 p-3.5 rounded-card bg-danger text-surface flex items-start gap-2.5 text-xs">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>
                        <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div role="status" class="mb-5 p-3.5 rounded-card bg-success text-surface flex items-start gap-2.5 text-xs">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <span class="font-medium leading-relaxed">{{ session('success') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <footer class="text-center text-xs text-ink-secondary pt-2">
                &copy; {{ date('Y') }} Kedai Kopi JelangPulang
            </footer>
        </div>

        <aside aria-hidden="true" class="hidden lg:flex relative bg-surface border-l border-beige-200 items-center justify-center overflow-hidden p-4">
            <img src="{{ asset('images/auth-illustration.svg') }}"
                 alt=""
                 width="600"
                 height="800"
                 decoding="async"
                 class="w-full h-full max-h-[580px] object-contain object-center select-none pointer-events-none">
        </aside>
    </div>
</body>
</html>
