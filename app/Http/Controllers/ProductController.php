<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a paginated listing of products.
     */
    public function index(): View
    {
        $data_toko = [
            'nama_toko' => 'Muhammad Eka Dafansyah',
            'alamat_toko' => 'Jl. Terus Jadian Kagak',
            'status_toko' => 'Belum Pasti',
        ];

        $data_product = Product::orderBy('id_product', 'desc')->paginate(10);

        return view('pages.product.show', [
            'data_toko' => $data_toko,
            'data_produk' => $data_product,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function addProduct(): View
    {
        return view('pages.product.addProduct');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(
            $this->productValidationRules(),
            $this->productValidationMessages()
        );

        Product::create([
            'name_product' => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product' => $request->desc_product,
            'id_category' => rand(1, 3),
        ]);

        return redirect('/product')->with('message', 'Data Berhasil Ditambahkan');
    }

    /**
     * Display the specified product details.
     */
    public function show(string $id): View
    {
        $produk_detail = Product::findOrFail($id);

        return view('pages.product.detail', [
            'detail_produk' => $produk_detail,
        ]);
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(string $id): View
    {
        $data_product = Product::findOrFail($id);

        return view('pages.product.editProduct', [
            'updated_produk' => $data_product,
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(string $id, Request $request): RedirectResponse
    {
        $request->validate(
            $this->productValidationRules(),
            $this->productValidationMessages()
        );

        Product::findOrFail($id)->update([
            'name_product' => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product' => $request->desc_product,
        ]);

        return redirect('/product')->with('message', 'Data Berhasil Diupdate');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Product::findOrFail($id)->delete();

        return redirect('/product')->with('message', 'Data Berhasil Dihapus');
    }

    /**
     * Validation rules shared by product store and update actions.
     *
     * @return array<string, string>
     */
    private function productValidationRules(): array
    {
        return [
            'name_product' => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product' => 'required',
        ];
    }

    /**
     * Custom validation messages for product input fields.
     *
     * @return array<string, string>
     */
    private function productValidationMessages(): array
    {
        return [
            'name_product.min' => 'Nama produk minimal 4 karakter.',
            'name_product.max' => 'Nama produk maksimal 20 karakter.',
            'name_product.required' => 'Nama produk wajib diisi.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer' => 'Stok produk harus berupa angka bulat.',
            'stock_product.min' => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer' => 'Harga produk harus berupa angka bulat.',
            'price_product.min' => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required' => 'Deskripsi produk wajib diisi.',
        ];
    }
}
