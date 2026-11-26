<?php

namespace Tests\Feature;

use App\Models\CategoryProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_index_displays_database_categories_with_pagination(): void
    {
        CategoryProduct::create([
            'category_name' => 'Makanan US',
            'description' => 'Berisikan list makanan sedap khas Amerika',
        ]);

        CategoryProduct::create([
            'category_name' => 'Makanan Asia',
            'description' => 'Berisikan list makanan sedap khas Asia',
        ]);

        $response = $this->get('/category');

        $response->assertStatus(200);
        $response->assertSee('Daftar Kategori');
        $response->assertSee('Makanan US');
        $response->assertSee('Berisikan list makanan sedap khas Amerika');
        $response->assertSee('Makanan Asia');
        $response->assertSee('Halaman : 1');
        $response->assertSee('Jumlah Data : 2');
        $response->assertSee('Data Per Halaman : 5');
    }

    public function test_category_index_shows_empty_state_when_no_categories_exist(): void
    {
        $response = $this->get('/category');

        $response->assertStatus(200);
        $response->assertSee('Data yang anda cari tidak ada');
    }
}
