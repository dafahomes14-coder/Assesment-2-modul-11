@extends('layouts.master')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3 border">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Selamat Datang di Belajar Laravel 12</h1>
            <p class="col-md-8 fs-5">Aplikasi Praktikum Pemrograman Web Interaktif 2 (CRUD Produk, Kategori Produk, dan Deployment VPS).</p>
            <a href="/product" class="btn btn-primary btn-lg">Lihat Produk Kami</a>
            <a href="/category" class="btn btn-outline-primary btn-lg">Lihat Kategori</a>
        </div>
    </div>
@endsection
