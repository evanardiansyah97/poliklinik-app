<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationSuccessNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_registration_displays_a_notification_on_the_login_page(): void
    {
        $this->post('/register', [
            'nama' => 'Pasien Baru',
            'alamat' => 'Jalan Sehat No. 1',
            'no_ktp' => '1234567890123456',
            'no_hp' => '081234567890',
            'email' => 'pasien.baru@example.com',
            'password' => 'password',
        ])->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Registrasi berhasil! Silakan login.');
    }

    public function test_registration_requires_exactly_16_digit_ktp_number(): void
    {
        $payload = [
            'nama' => 'Pasien Baru',
            'alamat' => 'Jalan Sehat No. 1',
            'no_hp' => '081234567890',
            'email' => 'pasien.ktp@example.com',
            'password' => 'password',
        ];

        $this->post('/register', $payload + ['no_ktp' => '123456789012345'])
            ->assertSessionHasErrors('no_ktp');

        $this->post('/register', $payload + ['no_ktp' => '12345678901234567'])
            ->assertSessionHasErrors('no_ktp');

        $this->post('/register', $payload + ['no_ktp' => '0123456789012345'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'pasien.ktp@example.com',
            'no_ktp' => '0123456789012345',
        ]);
    }

    public function test_registration_requires_exactly_12_digit_phone_number(): void
    {
        $payload = [
            'nama' => 'Pasien Baru',
            'alamat' => 'Jalan Sehat No. 1',
            'no_ktp' => '1234567890123456',
            'email' => 'pasien.hp@example.com',
            'password' => 'password',
        ];

        $this->post('/register', $payload + ['no_hp' => '08123456789'])
            ->assertSessionHasErrors('no_hp');

        $this->post('/register', $payload + ['no_hp' => '0812345678901'])
            ->assertSessionHasErrors('no_hp');

        $this->post('/register', $payload + ['no_hp' => '081234567890'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'pasien.hp@example.com',
            'no_hp' => '081234567890',
        ]);
    }
}
