<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicStorageFallbackRouteTest extends TestCase
{
    public function test_route_storage_fallback_menyajikan_gambar_publik_yang_valid(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('bukti.jpg', 200, 200)->store('payment_proofs', 'public');

        $response = $this->get('/storage/' . $path);

        $response->assertOk();
    }

    public function test_route_storage_fallback_menolak_ekstensi_non_gambar_dan_path_traversal(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('payment_proofs/arsip.zip', 'dummy');
        Storage::disk('public')->put('payment_proofs/shell.php', '<?php echo 1;');

        $this->get('/storage/payment_proofs/arsip.zip')->assertNotFound();
        $this->get('/storage/payment_proofs/shell.php')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
        $this->get('/storage/payment_proofs/tidak-ada.jpg')->assertNotFound();
    }
}
