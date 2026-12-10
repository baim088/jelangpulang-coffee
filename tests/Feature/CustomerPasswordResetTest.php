<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CustomerResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class CustomerPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\JelangPulangSeeder::class);
    }

    public function test_login_page_displays_forgot_password_link_and_pages_load()
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request'), false);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Lupa Kata Sandi?');

        $this->get(route('password.reset', ['token' => 'sample-token', 'email' => 'user@jelangpulang.test']))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru')
            ->assertSee('user@jelangpulang.test');
    }

    public function test_active_customer_receives_reset_notification_and_can_reset_password()
    {
        Notification::fake();

        $customer = User::where('email', 'user@jelangpulang.test')->firstOrFail();

        $this->post(route('password.email'), ['email' => $customer->email])
            ->assertRedirect()
            ->assertSessionHas('success');

        $capturedToken = null;
        Notification::assertSentTo(
            $customer,
            CustomerResetPasswordNotification::class,
            function (CustomerResetPasswordNotification $notification) use (&$capturedToken) {
                $capturedToken = $notification->token;
                return !empty($capturedToken);
            }
        );

        $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => $customer->email,
            'password' => 'kopisore123',
            'password_confirmation' => 'kopisore123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $customer->refresh();
        $this->assertTrue(Hash::check('kopisore123', $customer->password));

        // Token sekali pakai harus otomatis hangus
        $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => $customer->email,
            'password' => 'kopilain456',
            'password_confirmation' => 'kopilain456',
        ])->assertSessionHasErrors('email');

        // Pelanggan bisa login dengan sandi baru
        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'kopisore123',
        ])->assertRedirect(route('catalog.index'));
    }

    public function test_admin_kasir_inactive_and_unknown_emails_never_receive_reset_token_and_return_neutral_message()
    {
        Notification::fake();

        $neutral = 'Jika email tersebut terdaftar sebagai akun pelanggan aktif, tautan atur ulang kata sandi telah dikirim.';

        $inactiveCustomer = User::create([
            'name' => 'Pelanggan Nonaktif',
            'email' => 'nonaktif@jelangpulang.test',
            'role' => 'user',
            'is_active' => false,
            'password' => Hash::make('password'),
        ]);

        foreach (['admin@jelangpulang.test', 'kasir@jelangpulang.test', $inactiveCustomer->email, 'tidakada@jelangpulang.test'] as $email) {
            $this->post(route('password.email'), ['email' => $email])
                ->assertRedirect()
                ->assertSessionHas('success', $neutral);
        }

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_reset_endpoint_blocks_admin_and_kasir_even_with_valid_broker_token()
    {
        $admin = User::where('email', 'admin@jelangpulang.test')->firstOrFail();
        $kasir = User::where('email', 'kasir@jelangpulang.test')->firstOrFail();

        $adminToken = Password::broker()->createToken($admin);
        $kasirToken = Password::broker()->createToken($kasir);

        $this->post(route('password.update'), [
            'token' => $adminToken,
            'email' => $admin->email,
            'password' => 'hacked123',
            'password_confirmation' => 'hacked123',
        ])->assertSessionHasErrors('email');

        $this->post(route('password.update'), [
            'token' => $kasirToken,
            'email' => $kasir->email,
            'password' => 'hacked123',
            'password_confirmation' => 'hacked123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $admin->fresh()->password));
        $this->assertTrue(Hash::check('password', $kasir->fresh()->password));
    }
}
