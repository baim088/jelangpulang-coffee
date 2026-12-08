<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Refund;
use App\Models\StockItem;
use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_endpoint_notifikasi_admin_terproteksi_role_dan_kembalikan_kategori_lengkap(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($kasir)->getJson(route('admin.api_notifications'))->assertStatus(403);

        // 1. Trigger stok habis
        $kopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $kopi->update(['current_stock' => 0]);

        // 2. Trigger pengajuan refund
        $order = Order::create([
            'order_no' => 'JP-NOTIF-01',
            'customer_name' => 'Dimas',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
            'expired_at' => now()->subMinutes(2), // 3. Trigger order lewat batas waktu
        ]);

        Refund::create([
            'order_id' => $order->id,
            'amount' => 22000,
            'reason' => 'Pelanggan batal pesan',
            'method' => 'transfer',
            'status' => 'diajukan',
            'stok_action' => 'none',
            'requested_by' => $kasir->id,
        ]);

        // 4. Trigger produk racikan tanpa resep BoM
        $cat = Category::where('slug', 'signature')->firstOrFail();
        $draftProduct = Product::create([
            'category_id' => $cat->id,
            'name' => 'Menu Draft Tanpa BoM',
            'slug' => 'menu-draft-tanpa-bom',
            'price' => 25000,
            'type' => 'racikan',
            'has_hot' => true,
            'has_ice' => true,
            'is_active' => false,
        ]);

        // 5. Log aktivitas kritis (info saja, tidak menambah badge count)
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'void_order',
            'subject_type' => Order::class,
            'subject_id' => $order->id,
            'meta' => ['order_no' => 'JP-NOTIF-01'],
        ]);

        $res = $this->actingAs($admin)->getJson(route('admin.api_notifications'));
        $res->assertOk()
            ->assertJson([
                'changed' => true,
                'count' => 4,
            ]);

        $data = $res->json();
        $types = array_column($data['items'], 'type');

        $this->assertContains('stock_empty', $types);
        $this->assertContains('refund_pending', $types);
        $this->assertContains('missing_recipe', $types);
        $this->assertContains('order_expiring', $types);
        $this->assertCount(1, $data['activity_items']);
        $this->assertStringContainsString('Void Pesanan JP-NOTIF-01', $data['activity_items'][0]['title']);

        // Cek polling dengan version yang sama -> changed: false
        $this->actingAs($admin)
            ->getJson(route('admin.api_notifications', ['version' => $data['version']]))
            ->assertOk()
            ->assertJson([
                'changed' => false,
                'count' => 4,
            ]);

        // Cek dashboard merender widget lonceng notifikasi
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi Admin')
            ->assertSee($draftProduct->name);
    }
}
