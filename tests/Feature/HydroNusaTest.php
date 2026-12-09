<?php

namespace Tests\Feature;

use Tests\TestCase;

class HydroNusaTest extends TestCase
{
    public function test_home_page_renders_landing_sections_and_catalog_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Botol Minum Andalan untuk Setiap Aktivitas');
        $response->assertSee('Banyak Pilihan Warna');
        $response->assertSee('Penghargaan');
        $response->assertSee('Tersedia Di');
        $response->assertSee('Top Brand 2016-2020');
        $response->assertSee(route('products.index'), false);
        $response->assertSee(route('login.page'), false);
        $response->assertSee('vue-navbar');
        $response->assertSee('vue-chat-widget');
    }

    public function test_products_page_renders_vue_catalog_with_category_filter(): void
    {
        $response = $this->get('/produk?kategori=Tumbler');

        $response->assertStatus(200);
        $response->assertSee('vue-product-catalog');
        $response->assertSee('HydroNusa Pastel Matte 600 ml');
        $response->assertSee('HydroNusa ThermoLock 750 ml');
        $response->assertSee('Tumbler');
    }

    public function test_login_page_renders_full_page_auth_with_demo_credentials(): void
    {
        $response = $this->get('/masuk');

        $response->assertStatus(200);
        $response->assertSee('vue-auth-page');
        $response->assertSee('tes123@gmail.com');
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
