<x-customer-layout>
    <x-slot:title>Keranjang Pesanan - JelangPulang</x-slot:title>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-card bg-danger text-surface flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div class="text-sm space-y-1">
                    <p class="font-semibold">Keranjang belum dapat diperbarui</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-end justify-between gap-4 mb-8 pb-4 border-b border-beige-200">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-bold text-coffee-950 tracking-tight leading-tight">
                    Keranjang Pesanan
                </h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Sajian terpilih untuk menemani jeda soremu.
                </p>
            </div>
            <a href="{{ route('catalog.index') }}"
               class="min-h-11 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface border border-beige-300 text-xs font-semibold text-coffee-950 hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>Tambah Menu Lain</span>
            </a>
        </div>

        @if(empty($items))
            <div class="text-center py-16 px-6 bg-surface rounded-modal border border-beige-200 shadow-card">
                <svg class="w-12 h-12 mx-auto text-coffee-700 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                    <path d="M3 6h18" />
                    <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <h2 class="font-heading text-xl font-semibold text-coffee-950">Keranjang belanja masih kosong</h2>
                <p class="text-sm text-ink-secondary mt-1">Belum ada kopi atau camilan yang Anda pilih.</p>
                <a href="{{ route('catalog.index') }}"
                   class="min-h-11 inline-flex items-center justify-center mt-6 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                    Lihat Katalog Menu
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 space-y-4">
                    @foreach($items as $item)
                        <article x-data="{ submitting: false }" class="bg-surface rounded-card p-4 sm:p-5 shadow-card border border-beige-200 flex flex-col justify-between">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-cream-100 border border-beige-200 shrink-0">
                                        @if(!empty($item['photo']))
                                            <img src="{{ asset($item['photo']) }}"
                                                 alt="{{ $item['product_name'] }}"
                                                 width="80"
                                                 height="80"
                                                 loading="lazy"
                                                 decoding="async"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-coffee-700/70" aria-hidden="true">
                                                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M10 2v2" />
                                                    <path d="M14 2v2" />
                                                    <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                                                    <path d="M6 2v2" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 mb-1">
                                            <h2 class="font-heading text-lg font-semibold text-coffee-950 leading-snug">
                                                {{ $item['product_name'] }}
                                            </h2>
                                            @if($item['variant'] === 'ice')
                                                <span class="px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-medium">
                                                    Ice
                                                </span>
                                            @elseif($item['variant'] === 'hot')
                                                <span class="px-2.5 py-0.5 rounded-full bg-beige-200 text-coffee-950 text-xs font-medium">
                                                    Hot
                                                </span>
                                            @endif
                                        </div>

                                        <div class="text-xs text-ink-secondary space-y-1">
                                            @if(isset($item['options']['sweetness']))
                                                @php
                                                    $sweetnessLabel = match($item['options']['sweetness']) {
                                                        'no_sugar' => 'No Sugar',
                                                        'less_sugar', 'less' => 'Less Sugar',
                                                        'normal' => 'Normal',
                                                        default => ucwords(str_replace('_', ' ', $item['options']['sweetness'])),
                                                    };
                                                @endphp
                                                <p>Manis: <span class="font-medium text-ink">{{ $sweetnessLabel }}</span></p>
                                            @endif
                                            @if(isset($item['options']['ice_level']) && $item['variant'] === 'ice')
                                                <p>Es: <span class="font-medium text-ink">{{ ucwords(str_replace('_', ' ', $item['options']['ice_level'])) }}</span></p>
                                            @endif
                                            @if(!empty($item['add_ons']))
                                                <div class="pt-0.5">
                                                    <span class="font-semibold text-coffee-700">Tambahan:</span>
                                                    <ul class="list-disc list-inside text-ink mt-0.5">
                                                        @foreach($item['add_ons'] as $ao)
                                                            <li>{{ $ao['name'] }} (+Rp {{ number_format($ao['price'], 0, ',', '.') }})</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                            @if(!empty($item['note']))
                                                <p class="text-coffee-800 pt-0.5">Catatan: "{{ $item['note'] }}"</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <form method="POST"
                                      action="{{ route('cart.remove') }}"
                                      @submit="if (submitting) { $event.preventDefault(); return; } submitting = true">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $item['key'] }}">
                                    <button type="submit"
                                            :disabled="submitting"
                                            aria-label="Hapus {{ $item['product_name'] }} dari keranjang"
                                            class="w-11 h-11 rounded-full inline-flex items-center justify-center text-ink-secondary hover:text-danger hover:bg-cream-100 disabled:opacity-50 transition-colors motion-reduce:transition-none shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <div class="mt-4 pt-3.5 border-t border-beige-200 flex items-center justify-between gap-3">
                                <span class="font-body text-base font-semibold text-coffee-800 tabular-nums">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </span>

                                <div class="flex items-center gap-1 bg-cream-100 rounded-full p-1 border border-beige-200">
                                    <form method="POST"
                                          action="{{ route('cart.update') }}"
                                          class="inline"
                                          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                        <button type="submit"
                                                :disabled="submitting"
                                                aria-label="Kurangi jumlah {{ $item['product_name'] }}"
                                                class="w-11 h-11 rounded-full bg-surface border border-beige-200 inline-flex items-center justify-center font-semibold text-coffee-800 hover:bg-beige-200 disabled:opacity-50 transition-colors motion-reduce:transition-none">
                                            -
                                        </button>
                                    </form>

                                    <span class="w-9 text-center font-body text-sm font-semibold text-coffee-950 tabular-nums">{{ $item['qty'] }}</span>

                                    <form method="POST"
                                          action="{{ route('cart.update') }}"
                                          class="inline"
                                          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                        <button type="submit"
                                                :disabled="submitting || {{ $item['qty'] >= 50 ? 'true' : 'false' }}"
                                                aria-label="Tambah jumlah {{ $item['product_name'] }}"
                                                class="w-11 h-11 rounded-full bg-surface border border-beige-200 inline-flex items-center justify-center font-semibold text-coffee-800 hover:bg-beige-200 disabled:opacity-50 transition-colors motion-reduce:transition-none">
                                            +
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="lg:col-span-5 bg-surface rounded-modal p-6 shadow-card border border-beige-200 lg:sticky lg:top-24">
                    <h2 class="font-heading text-xl font-semibold text-coffee-950 mb-4 pb-3 border-b border-beige-200">
                        Ringkasan Pembayaran
                    </h2>

                    <dl class="space-y-3 text-sm mb-6">
                        <div class="flex items-center justify-between text-ink-secondary">
                            <dt>Subtotal Menu</dt>
                            <dd class="font-body text-base font-semibold text-ink tabular-nums">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="pt-3 border-t border-beige-200 flex items-center justify-between">
                            <dt class="font-heading text-lg font-semibold text-coffee-950">Total Tagihan</dt>
                            <dd class="font-heading text-2xl font-bold text-coffee-800 tabular-nums">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>

                    @if(auth()->check() && (auth()->user()->isKasir() || auth()->user()->isAdmin()))
                        <div class="p-4 rounded-card bg-beige-200/70 text-coffee-950 text-xs space-y-2.5 border border-beige-300">
                            <p class="font-semibold flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4" />
                                    <path d="M12 8h.01" />
                                </svg>
                                <span>Akun Staf Operasional</span>
                            </p>
                            <p class="text-xs leading-relaxed text-ink">
                                Anda masuk sebagai {{ auth()->user()->isAdmin() ? 'Admin' : 'Kasir' }}. Akun staf tidak melakukan pemesanan mandiri pelanggan.
                            </p>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="min-h-11 inline-flex w-full items-center justify-center py-2.5 px-4 rounded-full bg-coffee-800 text-surface font-semibold text-xs hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                                    Kembali ke Panel Admin
                                </a>
                            @else
                                <a href="{{ route('kasir.pos') }}"
                                   class="min-h-11 inline-flex w-full items-center justify-center py-2.5 px-4 rounded-full bg-coffee-800 text-surface font-semibold text-xs hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                                    Buka Sistem POS Kasir
                                </a>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('checkout.index') }}"
                           class="w-full min-h-11 py-3 px-6 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none inline-flex items-center justify-center text-center">
                            Lanjut ke Checkout
                        </a>

                        <p class="text-xs text-center text-ink-secondary mt-3">
                            Pembayaran via QRIS atau Tunai di Kasir.
                        </p>
                    @endif
                </aside>
            </div>
        @endif
    </div>
</x-customer-layout>
