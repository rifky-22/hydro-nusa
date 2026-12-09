<?php

namespace Tests\Feature;

use Tests\TestCase;

class HydroNusaTest extends TestCase
{
    public function test_home_page_renders_all_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Hydro');
        $response->assertSee('Botol Minum Andalan untuk Setiap Aktivitas');
        $response->assertSee('Banyak Pilihan Warna');
        $response->assertSee('Katalog Produk HydroNusa');
        $response->assertSee('Penghargaan');
        $response->assertSee('Tersedia Di');
        $response->assertSee('Top Brand 2016-2020');
    }

    public function test_login_demo_validates_and_redirects_with_status(): void
    {
        $invalid = $this->post('/masuk', [
            'email' => 'bukan-email',
            'password' => '123',
        ]);
        $invalid->assertSessionHasErrors(['email', 'password']);

        $valid = $this->post('/masuk', [
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
        ]);
        $valid->assertRedirect();
        $valid->assertSessionHas('status');
    }

    public function test_contact_message_validates_and_redirects_with_status(): void
    {
        $invalid = $this->post('/hubungi-kami', [
            'sender_name' => '',
            'message' => '',
        ]);
        $invalid->assertSessionHasErrors(['sender_name', 'message']);

        $valid = $this->post('/hubungi-kami', [
            'sender_name' => 'Budi',
            'message' => 'Apakah botol 1.000 ml ready warna teal?',
        ]);
        $valid->assertRedirect();
        $valid->assertSessionHas('status');
    }
}
