<x-admin-layout>
    <x-slot:title>Pengaturan Toko - Admin JelangPulang</x-slot:title>

    @php
        $qrisSrc = str_starts_with($settings['qris_image'], 'http')
            ? $settings['qris_image']
            : asset(ltrim($settings['qris_image'], '/'));
    @endphp

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Pengaturan Toko</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Kelola identitas kedai, jam operasional, batas waktu bayar QRIS, serta gambar QRIS ShopeePay resmi toko.
            </p>
        </div>

        @if($errors->any())
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Pengaturan toko belum dapat disimpan</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf
            @method('PUT')

            <section aria-labelledby="store-profile-heading" class="lg:col-span-7 bg-surface rounded-card border border-beige-200 shadow-card p-5 sm:p-6 space-y-4">
                <h2 id="store-profile-heading" class="font-heading text-lg font-semibold text-coffee-950 pb-3 border-b border-beige-200">
                    Profil &amp; Operasional Kedai
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="store_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                            Nama Toko <span class="text-danger">*</span>
                        </label>
                        <input id="store_name" type="text" name="store_name" value="{{ old('store_name', $settings['store_name']) }}" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="store_hours" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                            Jam Operasional <span class="text-danger">*</span>
                        </label>
                        <input id="store_hours" type="text" name="store_hours" value="{{ old('store_hours', $settings['store_hours']) }}" required
                               placeholder="Contoh: 15:00 - 22:00 WIB"
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>
                </div>

                <div>
                    <label for="store_tagline" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Tagline <span class="text-danger">*</span>
                    </label>
                    <input id="store_tagline" type="text" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline']) }}" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div>
                    <label for="store_description" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Deskripsi Singkat Kedai
                    </label>
                    <textarea id="store_description" name="store_description" rows="3"
                              class="w-full px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">{{ old('store_description', $settings['store_description']) }}</textarea>
                </div>

                <div>
                    <label for="store_address" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Alamat Kedai <span class="text-danger">*</span>
                    </label>
                    <input id="store_address" type="text" name="store_address" value="{{ old('store_address', $settings['store_address']) }}" required
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="store_email" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                            Email Kontak <span class="text-danger">*</span>
                        </label>
                        <input id="store_email" type="email" name="store_email" value="{{ old('store_email', $settings['store_email']) }}" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="store_phone" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                            No. WhatsApp / Telp <span class="text-danger">*</span>
                        </label>
                        <input id="store_phone" type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="payment_timeout_minutes" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                            Batas Bayar (Menit) <span class="text-danger">*</span>
                        </label>
                        <input id="payment_timeout_minutes" type="number" min="5" max="180" name="payment_timeout_minutes"
                               value="{{ old('payment_timeout_minutes', $settings['payment_timeout_minutes']) }}" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>
                </div>
            </section>

            <section aria-labelledby="store-qris-heading" class="lg:col-span-5 bg-surface rounded-card border border-beige-200 shadow-card p-5 sm:p-6 space-y-5">
                <h2 id="store-qris-heading" class="font-heading text-lg font-semibold text-coffee-950 pb-3 border-b border-beige-200">
                    QRIS Resmi Toko
                </h2>

                <div class="p-4 bg-cream-100 rounded-card border border-beige-200 text-center">
                    <img src="{{ $qrisSrc }}" alt="Kode QRIS Toko" width="192" height="192" decoding="async" class="w-48 h-48 object-contain mx-auto bg-white p-2 rounded-lg border border-beige-200">
                    <p class="text-xs text-ink-secondary mt-2.5">Tampil pada halaman pembayaran self-order dan POS QRIS kasir.</p>
                </div>

                <div>
                    <label for="qris_image" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                        Ganti Gambar QRIS <span class="font-normal text-ink-secondary">(JPG/PNG/WebP, maks. 2 MB)</span>
                    </label>
                    <input id="qris_image" type="file" name="qris_image" accept="image/jpeg,image/png,image/webp"
                           class="w-full min-h-11 text-xs text-ink file:mr-3 file:min-h-9 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-coffee-800 file:text-surface hover:file:bg-coffee-950 p-2 rounded-input bg-cream-100 border border-beige-200">
                </div>

                <button type="submit"
                        class="w-full min-h-11 py-3 px-6 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 transition-colors">
                    Simpan Pengaturan Toko
                </button>
            </section>
        </form>
    </div>
</x-admin-layout>
