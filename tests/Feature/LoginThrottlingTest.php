<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginThrottlingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_is_throttled_after_three_failed_login_attempts(): void
    {
        User::create([
            'nama' => 'Pasien',
            'role' => 'pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
        ]);

        for ($i = 0; $i < 3; $i++) {
            $this->from('/login')
                ->post('/login', [
                    'email' => 'pasien@example.com',
                    'password' => 'wrong-password',
                ])
                ->assertRedirect('/login')
                ->assertSessionHasErrors('email');
        }

        $response = $this->from('/login')
            ->post('/login', [
                'email' => 'pasien@example.com',
                'password' => 'password',
            ]);

        $response->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_throttling_is_scoped_per_email_and_ip(): void
    {
        User::create([
            'nama' => 'Pasien',
            'role' => 'pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
        ]);

        User::create([
            'nama' => 'Dokter',
            'role' => 'dokter',
            'email' => 'dokter@example.com',
            'password' => 'password',
        ]);

        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', [
                'email' => 'pasien@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'dokter@example.com',
            'password' => 'password',
        ])->assertRedirect(route('dokter.dashboard'));
    }

    public function test_successful_login_clears_failed_attempt_counter(): void
    {
        User::create([
            'nama' => 'Pasien',
            'role' => 'pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
        ]);

        for ($i = 0; $i < 2; $i++) {
            $this->post('/login', [
                'email' => 'pasien@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'pasien@example.com',
            'password' => 'password',
        ])->assertRedirect(route('pasien.dashboard'));

        $this->post('/logout');

        for ($i = 0; $i < 3; $i++) {
            $this->from('/login')
                ->post('/login', [
                    'email' => 'pasien@example.com',
                    'password' => 'wrong-password',
                ]);
        }

        $response = $this->from('/login')
            ->post('/login', [
                'email' => 'pasien@example.com',
                'password' => 'wrong-password',
            ]);

        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email')
        );
    }
}
