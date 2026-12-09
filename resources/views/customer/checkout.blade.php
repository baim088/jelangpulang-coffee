<x-customer-layout>
    <x-slot:title>Konfirmasi Pesanan - JelangPulang</x-slot:title>

    <div x-data="{
            orderType: @js(old('order_type', 'dinein')),
            paymentMethod: @js(old('payment_method', 'qris')),
            submitting: false
        }"
        class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-card bg-danger text-surface flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div class="text-sm space-y-1">
                    <p class="font-semibold">Pesanan belum dapat diproses</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="mb-6 pb-4 border-b border-beige-200 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-bold text-coffee-950 tracking-tight leading-tight">
                    Konfirmasi &amp; Pembayaran
                </h1>
            </div>
            <a href="{{ route('cart.index') }}"
               class="min-h-11 inline-flex items-center px-4 py-2 rounded-full bg-surface border border-beige-300 text-xs font-semibold text-coffee-950 hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                Ubah Keranjang
            </a>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" @submit="submitting = true" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <div class="lg:col-span-7 space-y-6">
                <section aria-labelledby="checkout-customer-heading" class="bg-surface rounded-card p-6 shadow-card border border-beige-200 space-y-5">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-beige-200">
                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <h2 id="checkout-customer-heading" class="font-heading text-xl font-semibold text-coffee-950">Informasi Pemesan</h2>
                    </div>

                    <div role="group" aria-label="Tipe layanan pesanan" class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-1 bg-cream-100 border border-beige-200 rounded-2xl sm:rounded-full">
                        <button type="button"
                                @click="orderType = 'dinein'"
                                :aria-pressed="(orderType === 'dinein').toString()"
                                :class="orderType === 'dinein' ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink-secondary hover:text-coffee-950'"
                                class="min-h-11 px-3 py-2 rounded-full text-xs flex items-center justify-center gap-1.5 transition-colors motion-reduce:transition-none">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 10h18" />
                                <path d="M5 10v10" />
                                <path d="M19 10v10" />
                                <path d="M12 10v10" />
                                <path d="M4 6h16a1 1 0 0 1 1 1v3H3V7a1 1 0 0 1 1-1Z" />
                            </svg>
                            <span>Dine-in (Di Tempat)</span>
                        </button>
                        <button type="button"
                                @click="orderType = 'takeaway'"
                                :aria-pressed="(orderType === 'takeaway').toString()"
                                :class="orderType === 'takeaway' ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink-secondary hover:text-coffee-950'"
                                class="min-h-11 px-3 py-2 rounded-full text-xs flex items-center justify-center gap-1.5 transition-colors motion-reduce:transition-none">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <span>Bawa Pulang (Takeaway)</span>
                        </button>
                    </div>
                    <input type="hidden" name="order_type" :value="orderType">

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1.5" for="customer_name">
                            Nama Pemesan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="customer_name"
                               name="customer_name"
                               required
                               value="{{ old('customer_name', auth()->user()?->name) }}"
                               placeholder="Masukkan nama lengkap atau panggilan"
                               class="w-full min-h-11 px-4 py-2.5 rounded-input bg-cream-100 text-sm text-ink placeholder:text-ink-secondary border border-beige-200 focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                        @error('customer_name')
                            <p class="text-danger text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="orderType === 'dinein'">
                        <label class="block text-sm font-medium text-ink mb-1.5" for="table_no">
                            Nomor Meja <span x-show="orderType === 'dinein'" class="text-danger">*</span> <span class="text-xs font-normal text-ink-secondary">(Isi angka saja sesuai stiker meja kedai)</span>
                        </label>
                        <input type="text"
                               inputmode="numeric"
                               pattern="[0-9]*"
                               maxlength="3"
                               :required="orderType === 'dinein'"
                               oninput="this.value = this.value.replace(/\D+/g, '').slice(0, 3)"
                               id="table_no"
                               name="table_no"
                               value="{{ old('table_no') }}"
                               placeholder="Contoh: 04"
                               class="w-full min-h-11 px-4 py-2.5 rounded-input bg-cream-100 text-sm text-ink placeholder:text-ink-secondary border border-beige-200 focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                        @error('table_no')
                            <p class="text-danger text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section aria-labelledby="checkout-payment-heading" class="bg-surface rounded-card p-6 shadow-card border border-beige-200 space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-beige-200">
                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="14" x="2" y="5" rx="2" />
                            <line x1="2" x2="22" y1="10" y2="10" />
                        </svg>
                        <h2 id="checkout-payment-heading" class="font-heading text-xl font-semibold text-coffee-950">Metode Pembayaran</h2>
                    </div>

                    <fieldset class="space-y-3">
                        <legend class="sr-only">Pilih metode pembayaran</legend>

                        <label class="flex items-start gap-3 p-4 rounded-card border-2 transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                               :class="paymentMethod === 'qris' ? 'border-coffee-800 bg-cream-100' : 'border-beige-200 bg-surface hover:border-beige-300'">
                            <input type="radio"
                                   name="payment_method"
                                   value="qris"
                                   x-model="paymentMethod"
                                   class="mt-1 w-4 h-4 accent-coffee-800 shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="font-heading text-base font-semibold text-coffee-950 block">QRIS</span>
                                <p class="text-xs text-ink-secondary mt-1 leading-relaxed">
                                    Scan kode QR di ponsel dan unggah bukti transfer. Pesanan langsung diverifikasi kasir tanpa antre di meja kasir.
                                </p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-card border-2 transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                               :class="paymentMethod === 'pay_at_counter' ? 'border-coffee-800 bg-cream-100' : 'border-beige-200 bg-surface hover:border-beige-300'">
                            <input type="radio"
                                   name="payment_method"
                                   value="pay_at_counter"
                                   x-model="paymentMethod"
                                   class="mt-1 w-4 h-4 accent-coffee-800 shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="font-heading text-base font-semibold text-coffee-950 block">Bayar di Kasir (Tunai)</span>
                                <p class="text-xs text-ink-secondary mt-1 leading-relaxed">
                                    Pesan sekarang dari HP, lalu sebutkan nomor pesanan Anda ke meja kasir untuk membayar tunai.
                                </p>
                            </div>
                        </label>
                    </fieldset>
                    @error('payment_method')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </section>
            </div>

            <aside class="lg:col-span-5 bg-surface rounded-card p-6 shadow-card border border-beige-200 lg:sticky lg:top-28 space-y-4">
                <h2 class="font-heading text-xl font-semibold text-coffee-950 pb-3 border-b border-beige-200">
                    Detail Pesanan
                </h2>

                <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                    @foreach($items as $it)
                        <div class="flex items-start justify-between gap-3 text-xs">
                            <div class="flex-1 min-w-0 space-y-0.5">
                                <p class="font-semibold text-ink leading-snug">
                                    {{ $it['qty'] }}x {{ $it['product_name'] }}@if(!empty($it['variant']) && in_array($it['variant'], ['ice', 'hot'])) ({{ $it['variant'] === 'ice' ? 'Ice' : 'Hot' }})@endif
                                </p>
                                @if(isset($it['options']['sweetness']) || (isset($it['options']['ice_level']) && ($it['variant'] ?? null) === 'ice'))
                                    <p class="text-[11px] text-ink-secondary">
                                        @php
                                            $parts = [];
                                            if (isset($it['options']['sweetness'])) {
                                                $parts[] = match($it['options']['sweetness']) {
                                                    'no_sugar' => 'No Sugar',
                                                    'less_sugar', 'less' => 'Less Sugar',
                                                    'normal' => 'Normal',
                                                    default => ucwords(str_replace('_', ' ', $it['options']['sweetness'])),
                                                };
                                            }
                                            if (isset($it['options']['ice_level']) && ($it['variant'] ?? null) === 'ice') {
                                                $parts[] = ucwords(str_replace('_', ' ', $it['options']['ice_level']));
                                            }
                                        @endphp
                                        {{ implode(' · ', $parts) }}
                                    </p>
                                @endif
                                @if(!empty($it['add_ons']))
                                    <p class="text-[11px] text-coffee-700 font-medium">
                                        + {{ implode(', ', array_column($it['add_ons'], 'name')) }}
                                    </p>
                                @endif
                            </div>
                            <span class="font-body font-semibold text-ink tabular-nums shrink-0">Rp {{ number_format($it['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-beige-200 flex items-baseline justify-between gap-3">
                    <span class="text-sm font-medium text-ink-secondary">Total Tagihan</span>
                    <span class="font-heading text-2xl font-bold text-coffee-800 tabular-nums">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <button type="submit"
                        :disabled="submitting"
                        class="w-full min-h-11 py-3 px-6 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-70 transition-colors motion-reduce:transition-none text-center mt-2">
                    <span x-text="submitting ? 'Memproses Pesanan...' : 'Konfirmasi & Buat Pesanan'">Konfirmasi &amp; Buat Pesanan</span>
                </button>

                <p class="text-xs text-center text-ink-secondary leading-relaxed">
                    Pesanan akan segera disiapkan barista setelah pembayaran terkonfirmasi.
                </p>
            </aside>
        </form>
    </div>
</x-customer-layout>
