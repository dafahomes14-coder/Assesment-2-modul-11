@extends('layouts.master')

@section('content')
    <h1>Tentang Kami</h1>
    <hr>
    <div class="card">
        <div class="card-header">Biodata Mahasiswa</div>
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $nama }}</p>
            <p><strong>Kelas:</strong> {{ $kelas }}</p>
            <p class="mb-0"><strong>NIM:</strong> {{ $nim }}</p>
        </div>
    </div>
@endsection
