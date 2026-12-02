@extends('layouts.app')
@section('title', 'Cara Menyewa')
@section('content')
<h1 class="h3 mb-1">Cara menyewa</h1>
<p class="text-body-secondary">Lima langkah dari memilih slot sampai tanda tangan perjanjian.</p>

<ol class="list-group list-group-numbered mb-4">
    <li class="list-group-item">Pilih slot yang tersedia di beranda dan cek tanggalnya.</li>
    <li class="list-group-item">Masuk atau daftar akun penyewa.</li>
    <li class="list-group-item">Isi tipe mobil, plat, lama sewa, dan tanggal mulai di halaman Ajukan Sewa.</li>
    <li class="list-group-item">Tunggu jawaban pemilik, paling lama 1&times;24 jam. Pantau status di &ldquo;Pengajuan Saya&rdquo;.</li>
    <li class="list-group-item">Setelah diterima, transfer dan unggah bukti bayar. Surat perjanjian ditandatangani bersama pemilik.</li>
</ol>

<div class="card card-body mb-4">
    <strong>Tidak bisa datang langsung?</strong>
    <p class="mb-2">Cetak surat perjanjian, tanda tangani bermaterai, lalu unggah foto atau scan-nya di &ldquo;Pengajuan Saya&rdquo;. Kirim surat asli ke pemilik lewat kurir.</p>
    <div><a href="{{ route('agreement.template') }}" target="_blank">Lihat templat surat perjanjian</a></div>
</div>

<a class="btn btn-primary" href="{{ route('garages.apply') }}">Ajukan sewa</a>
<a class="btn btn-outline-secondary" href="{{ route('garages.index') }}">Kembali ke beranda</a>
@endsection
