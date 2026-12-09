<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'user_id',
        'customer_name',
        'table_no',
        'channel', // self_order, walk_in
        'status', // menunggu_verifikasi, diproses, selesai, dibatalkan
        'payment_method', // qris, cash, pay_at_counter
        'subtotal',
        'total',
        'cash_received',
        'change_amount',
        'payment_proof',
        'cancel_reason',
        'paid_at',
        'processed_by',
        'expired_at',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'total' => 'integer',
        'cash_received' => 'integer',
        'change_amount' => 'integer',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function refund()
    {
        return $this->hasOne(Refund::class);
    }

    public function isMenungguVerifikasi(): bool
    {
        return $this->status === 'menunggu_verifikasi';
    }

    public function isDiproses(): bool
    {
        return $this->status === 'diproses';
    }

    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    public function isDibatalkan(): bool
    {
        return $this->status === 'dibatalkan';
    }

    public function needsQrisProof(): bool
    {
        return $this->isMenungguVerifikasi()
            && $this->payment_method === 'qris'
            && empty($this->payment_proof);
    }

    /**
     * Format label lokasi meja yang konsisten tanpa awalan "Meja" ganda.
     */
    public function tableLabel(): string
    {
        $raw = trim((string) $this->table_no);
        if ($raw === '' || strcasecmp($raw, 'Takeaway') === 0) {
            return 'Takeaway';
        }

        $stripped = trim((string) preg_replace('/^meja\s+/i', '', $raw));
        if ($stripped === '') {
            return 'Takeaway';
        }

        if (strcasecmp($stripped, 'Langsung') === 0) {
            return 'Dine-in (Di Tempat)';
        }

        return 'Meja ' . $stripped;
    }

    /**
     * Format label metode pembayaran yang rapi untuk pelanggan, kasir, dan laporan.
     */
    public function paymentLabel(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS',
            'cash', 'tunai' => 'Tunai',
            'pay_at_counter' => 'Bayar di Kasir',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }
}
