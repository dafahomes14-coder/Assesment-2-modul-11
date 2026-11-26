<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_index_displays_paginated_products_and_rupiah_format(): void
    {
        Product::create([
            'name_product' => 'Cheese Pizza',
            'stock_product' => 12,
            'price_product' => 45000,
            'desc_product' => 'BBQ sauce',
            'id_category' => 1,
        ]);

        $response = $this->get('/product');

        $response->assertStatus(200);
        $response->assertSee('Muhammad Eka Dafansyah');
        $response->assertSee('Cheese Pizza');
        $response->assertSee('Rp. 45.000');
        $response->assertSee('Halaman : 1');
        $response->assertSee('Jumlah Data : 1');
        $response->assertSee('Data Per Halaman : 10');
    }

    public function test_add_product_form_is_reachable_above_show_route(): void
    {
        $response = $this->get('/product/addProduct');

        $response->assertStatus(200);
        $response->assertSee('Tambah Data Produk');
    }

    public function test_store_product_validates_input_fields(): void
    {
        $response = $this->post('/product', [
            'name_product' => 'ab',
            'stock_product' => -1,
            'price_product' => 'invalid',
            'desc_product' => '',
        ]);

        $response->assertSessionHasErrors([
            'name_product',
            'stock_product',
            'price_product',
            'desc_product',
        ]);
    }

    public function test_store_product_creates_record_and_redirects(): void
    {
        $response = $this->post('/product', [
            'name_product' => 'Burger Eka 123',
            'stock_product' => 15,
            'price_product' => 25000,
            'desc_product' => 'Chili sauce',
        ]);

        $response->assertRedirect('/product');
        $response->assertSessionHas('message', 'Data Berhasil Ditambahkan');

        $this->assertDatabaseHas('products', [
            'name_product' => 'Burger Eka 123',
            'stock_product' => 15,
            'price_product' => 25000,
            'desc_product' => 'Chili sauce',
        ]);
    }

    public function test_show_edit_update_and_destroy_product(): void
    {
        $product = Product::create([
            'name_product' => 'Little Burger',
            'stock_product' => 10,
            'price_product' => 30000,
            'desc_product' => 'Garlic sauce',
            'id_category' => 1,
        ]);

        $this->get('/product/'.$product->id_product)
            ->assertStatus(200)
            ->assertSee('Little Burger')
            ->assertSee('Rp. 30.000');

        $this->get('/product/'.$product->id_product.'/edit')
            ->assertStatus(200)
            ->assertSee('Edit Data Produk')
            ->assertSee('Little Burger');

        $this->put('/product/'.$product->id_product, [
            'name_product' => 'Super Burger',
            'stock_product' => 25,
            'price_product' => 40000,
            'desc_product' => 'Mayonnaise sauce',
        ])
            ->assertRedirect('/product')
            ->assertSessionHas('message', 'Data Berhasil Diupdate');

        $this->assertDatabaseHas('products', [
            'id_product' => $product->id_product,
            'name_product' => 'Super Burger',
            'stock_product' => 25,
            'price_product' => 40000,
        ]);

        $this->delete('/product/'.$product->id_product)
            ->assertRedirect('/product')
            ->assertSessionHas('message', 'Data Berhasil Dihapus');

        $this->assertDatabaseMissing('products', [
            'id_product' => $product->id_product,
        ]);
    }
}
