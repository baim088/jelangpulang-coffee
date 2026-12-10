<?php

namespace Tests\Feature;

use App\Mail\RegisterOtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterOtpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\JelangPulangSeeder::class);
    }

    public function test_register_sends_6_digit_otp_and_creates_verified_customer_after_valid_otp(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Sinta Dewi',
            'email' => 'Sinta.Dewi@gmail.com',
            'phone' => '081298765432',
            'password' => 'kopisore123',
            'password_confirmation' => 'kopisore123',
        ])
            ->assertRedirect(route('register.verify'))
            ->assertSessionHas('pending_otp_email', 'sinta.dewi@gmail.com');

        // Belum masuk ke tabel users sebelum verifikasi OTP
        $this->assertDatabaseMissing('users', ['email' => 'sinta.dewi@gmail.com']);

        $otpRecord = EmailOtp::where('email', 'sinta.dewi@gmail.com')->first();
        $this->assertNotNull($otpRecord);

        $sentCode = null;
        Mail::assertSent(RegisterOtpMail::class, function (RegisterOtpMail $mail) use (&$sentCode) {
            $sentCode = $mail->otpCode;
            return $mail->hasTo('sinta.dewi@gmail.com') && preg_match('/^\d{6}$/', $mail->otpCode) === 1;
        });
        $this->assertNotSame($sentCode, $otpRecord->otp_hash);
        $this->assertTrue(Hash::check($sentCode, $otpRecord->otp_hash));

        $this->get(route('register.verify'))
            ->assertOk()
            ->assertSee('sinta.dewi@gmail.com');

        $this->post(route('register.verify.submit'), ['otp' => $sentCode])
            ->assertRedirect(route('catalog.index'))
            ->assertSessionMissing('pending_otp_email');

        $created = User::where('email', 'sinta.dewi@gmail.com')->firstOrFail();
        $this->assertSame('user', $created->role);
        $this->assertTrue((bool) $created->is_active);
        $this->assertNotNull($created->email_verified_at);
        $this->assertAuthenticatedAs($created);
        $this->assertDatabaseMissing('email_otps', ['email' => 'sinta.dewi@gmail.com']);
    }

    public function test_wrong_otp_tracks_attempts_and_invalidates_after_five_failures(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Bima Sakti',
            'email' => 'bima@gmail.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('register.verify'));

        for ($i = 1; $i <= 4; $i++) {
            $this->post(route('register.verify.submit'), ['otp' => '000000'])
                ->assertSessionHasErrors('otp');
        }

        // Percobaan ke-5 gagal & menghanguskan OTP hash
        $this->post(route('register.verify.submit'), ['otp' => '000000'])
            ->assertSessionHas('error');

        $record = EmailOtp::where('email', 'bima@gmail.com')->firstOrFail();
        $this->assertSame(5, $record->attempts);
        $this->assertSame('', $record->otp_hash);
        $this->assertGuest();
    }

    public function test_expired_otp_is_rejected_and_resend_enforces_cooldown(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Rani Putri',
            'email' => 'rani@gmail.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('register.verify'));

        // Cooldown 60 detik masih aktif
        $this->post(route('register.resend_otp'))
            ->assertSessionHas('error');

        $record = EmailOtp::where('email', 'rani@gmail.com')->firstOrFail();
        $record->update([
            'expires_at' => now()->subMinute(),
            'resend_available_at' => now()->subSecond(),
        ]);

        // OTP kedaluwarsa ditolak
        $this->post(route('register.verify.submit'), ['otp' => '123456'])
            ->assertSessionHas('error');

        // Kirim ulang berhasil setelah cooldown lewat
        $this->post(route('register.resend_otp'))
            ->assertSessionHas('success');

        Mail::assertSentCount(2);
    }

    public function test_verify_page_without_pending_session_redirects_to_register(): void
    {
        $this->get(route('register.verify'))->assertRedirect(route('register'));
        $this->post(route('register.verify.submit'), ['otp' => '123456'])->assertRedirect(route('register'));
    }
}
