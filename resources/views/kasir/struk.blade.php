<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $order->order_no }} - JelangPulang</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: 58mm auto;
            margin: 0;
        }

        body {
            font-family: 'Inter', 'Courier New', Courier, monospace;
            font-variant-numeric: tabular-nums;
            font-size: 11px;
            line-height: 1.35;
            color: #000000;
            background: #ffffff;
            margin: 0;
            padding: 8px;
            width: 58mm;
            box-sizing: border-box;
        }

        .text-center { text-align: center; }
        .font-bold { font-weight: 700; }
        .divider {
            border-top: 1px dashed #000000;
            margin: 6px 0;
        }
        .double-divider {
            border-top: 1px double #000000;
            margin: 6px 0;
        }
        .flex {
            display: flex;
            justify-content: space-between;
            gap: 6px;
        }

        @media screen {
            html {
                background: #F5F0E5;
                min-height: 100%;
            }
            body {
                margin: 24px auto;
                box-shadow: 0 2px 10px rgba(48, 35, 29, 0.08);
                border: 1px solid #E8DCCB;
                border-radius: 8px;
            }
            .no-print {
                margin-bottom: 12px;
                text-align: center;
            }
            .btn-print {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                min-height: 44px;
                padding: 10px 18px;
                background: #4A382D;
                color: #FFFDF9;
                border: none;
                border-radius: 9999px;
                cursor: pointer;
                font-family: 'Inter', sans-serif;
                font-size: 12px;
                font-weight: 600;
            }
            .btn-print:hover {
                background: #30231D;
            }
            .btn-print:focus-visible {
                outline: 2px solid #4A382D;
                outline-offset: 2px;
            }
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                width: 100%;
                margin: 0;
                padding: 4px;
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button type="button" class="btn-print" onclick="window.print()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <rect width="12" height="8" x="6" y="14" />
            </svg>
            <span>Cetak Struk</span>
        </button>
    </div>

    <div class="text-center">
        <img src="{{ asset('images/logo.webp') }}" alt="JelangPulang" width="888" height="248" style="max-height: 28px; width: auto; margin: 0 auto 4px auto; display: block; filter: grayscale(100%);">
        <div class="font-bold" style="font-size: 13px; letter-spacing: 0.5px;">JELANGPULANG</div>
        <div style="font-size: 9px;">{{ \App\Models\StoreSetting::get('store_tagline', 'Satu gelas sebelum arah pulang') }}</div>
        <div style="font-size: 9px; margin-top: 2px;">{{ \App\Models\StoreSetting::get('store_address', 'Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160') }}</div>
        <div style="font-size: 9px;">Telp: {{ \App\Models\StoreSetting::get('store_phone', '087778417496') }}</div>
    </div>

    <div class="divider"></div>

    <div class="flex">
        <span>No: {{ $order->order_no }}</span>
        <span>{{ $order->created_at->format('d/m/y H:i') }}</span>
    </div>
    <div class="flex">
        <span>Kasir: {{ $order->processor->name ?? (auth()->user()->name ?? 'Kasir') }}</span>
        <span>Meja: {{ $order->table_no ?? 'Takeaway' }}</span>
    </div>
    <div>Pelanggan: {{ $order->customer_name }}</div>

    <div class="divider"></div>

    @foreach($order->items->whereNull('parent_id') as $item)
        <div style="margin-bottom: 4px;">
            <div class="font-bold">{{ $item->product_name }}</div>
            <div class="flex" style="font-size: 10px; padding-left: 4px;">
                <span>
                    {{ $item->qty }} x {{ number_format($item->unit_price, 0, ',', '.') }}
                    @if($item->variant) ({{ ucfirst(strtolower($item->variant)) }}) @endif
                </span>
                <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>

            @if(!empty($item->options))
                @php
                    $optParts = [];
                    if (isset($item->options['sweetness'])) {
                        $optParts[] = match($item->options['sweetness']) {
                            'no_sugar' => 'No Sugar',
                            'less_sugar', 'less' => 'Less Sugar',
                            'normal' => 'Normal',
                            default => ucwords(str_replace('_', ' ', $item->options['sweetness'])),
                        };
                    }
                    if (isset($item->options['ice_level'])) {
                        $optParts[] = ucwords(str_replace('_', ' ', $item->options['ice_level']));
                    }
                @endphp
                @if(!empty($optParts))
                    <div style="font-size: 9px; padding-left: 6px;">{{ implode(', ', $optParts) }}</div>
                @endif
            @endif

            @foreach($item->addOns as $addOn)
                <div class="flex" style="font-size: 9px; padding-left: 10px;">
                    <span>+ {{ $addOn->product_name }}</span>
                    <span>{{ number_format($addOn->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach

            @if($item->note)
                <div style="font-size: 9px; font-style: italic; padding-left: 6px;">*{{ $item->note }}</div>
            @endif
        </div>
    @endforeach

    <div class="divider"></div>

    <div class="flex">
        <span>Subtotal:</span>
        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
    </div>
    <div class="flex font-bold" style="font-size: 12px; margin-top: 2px;">
        <span>Total:</span>
        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    <div class="flex">
        <span>Metode:</span>
        <span class="font-bold">{{ $order->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</span>
    </div>

    @if($order->payment_method === 'cash' && $order->cash_received)
        <div class="flex">
            <span>Diterima:</span>
            <span>Rp {{ number_format($order->cash_received, 0, ',', '.') }}</span>
        </div>
        <div class="flex font-bold">
            <span>Kembalian:</span>
            <span>Rp {{ number_format($order->change_amount ?? 0, 0, ',', '.') }}</span>
        </div>
    @elseif($order->payment_method === 'qris')
        <div class="flex">
            <span>Status:</span>
            <span class="font-bold">Lunas</span>
        </div>
    @endif

    <div class="double-divider"></div>

    <div class="text-center" style="font-size: 9px; margin-top: 6px;">
        <div>Terima kasih atas kunjungan Anda.</div>
        <div style="margin-top: 2px;">Selamat Menikmati Jelang Pulang.</div>
    </div>

</body>
</html>
