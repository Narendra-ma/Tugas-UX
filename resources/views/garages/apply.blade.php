@extends('layouts.app')
@section('title', 'Ajukan Sewa')
@section('content')
@php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $free = $garage->slots->filter(fn ($s) => $s->displayStatus() === 'tersedia');
    $unit = ['daily' => 'hari', 'weekly' => 'minggu', 'monthly' => 'bulan'];
    $fmt = fn ($d) => \Carbon\Carbon::parse($d)->translatedFormat('d F Y');
@endphp
<a href="{{ route('garages.index') }}">&larr; Kembali ke beranda</a>
<h1 class="h3 mt-2 mb-1">Ajukan sewa</h1>
<p class="text-body-secondary">{{ $garage->name }}, {{ $garage->city }}. Pemilik menjawab paling lama 1&times;24 jam.</p>

<h2 class="h5 mt-4">1. Kapan dan berapa lama?</h2>
<form method="GET" action="{{ route('garages.apply') }}" class="row g-2 mb-2">
    <div class="col-md-4">
        <label class="form-label" for="start_date">Mulai sewa</label>
        <input class="form-control" type="date" id="start_date" name="start_date" value="{{ $start }}" min="{{ today()->toDateString() }}">
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label" for="qty">Lama sewa</label>
        <input class="form-control" type="number" id="qty" name="qty" min="1" max="24" value="{{ $qty }}">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="period">Satuan</label>
        <select class="form-select" id="period" name="period">
            @foreach ($unit as $key => $name)
                <option value="{{ $key }}" @selected($period === $key)>{{ $name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-outline-primary w-100">Cek slot kosong</button>
    </div>
</form>
<p class="mb-4"><strong>{{ $fmt($start) }} sampai {{ $fmt($end) }}</strong> ({{ $days }} hari)</p>

<h2 class="h5">2. Pilih slot dan isi data mobil</h2>
@if (auth()->user()->isOwner())
    <div class="alert alert-secondary">Akun pemilik tidak bisa mengajukan sewa. Buka <a href="{{ route('owner.dashboard') }}">Ringkasan</a> untuk mengelola garasi.</div>
@elseif ($free->isEmpty())
    <div class="alert alert-warning">Semua slot terisi pada tanggal ini. Ganti tanggal mulai atau lama sewa di atas.</div>
@else
    <form method="POST" action="{{ route('bookings.store', $garage) }}">
        @csrf
        <input type="hidden" name="start_date" value="{{ $start }}">
        <input type="hidden" name="end_date" value="{{ $end }}">
        <input type="hidden" name="period" value="{{ $period }}">

        <div class="row g-2 mb-3">
            @foreach ($free as $slot)
                <div class="col-6 col-md-4 col-lg-3">
                    <input type="radio" class="btn-check" name="slot_id" id="slot{{ $slot->id }}" value="{{ $slot->id }}" required @checked(old('slot_id') == $slot->id)>
                    <label class="btn btn-outline-primary w-100 text-start py-2" for="slot{{ $slot->id }}">
                        <span class="fs-5 fw-bold d-block">Slot {{ $slot->code }}</span>
                        <span class="small d-block">{{ $slot->note ?: 'Slot mobil' }}</span>
                        <span class="small d-block">{{ $rp($garage->priceFor($period)) }} / {{ $unit[$period] }}</span>
                    </label>
                </div>
            @endforeach
        </div>
        @error('slot_id')<div class="text-danger mb-2">{{ $message }}</div>@enderror

        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="car_type">Tipe mobil</label>
                <input class="form-control" id="car_type" name="car_type" value="{{ old('car_type') }}" placeholder="Avanza, Brio..." required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="plate">Plat nomor</label>
                <input class="form-control" id="plate" name="plate" value="{{ old('plate') }}" placeholder="DK 1234 AB" required>
            </div>
        </div>

        <div class="card card-body mb-3">
            <div class="text-body-secondary">Perkiraan total</div>
            <div class="h3 mb-0">{{ $rp($total) }}</div>
            @if ($discount)<div class="small text-success">Sudah termasuk diskon {{ $discount }}%.</div>@endif
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="agree" name="agree" value="1" required>
            <label class="form-check-label" for="agree">
                Saya setuju dengan Syarat &amp; Ketentuan dan mengizinkan pemilik menyimpan data identitas serta plat kendaraan saya.
            </label>
        </div>
        <button class="btn btn-primary btn-lg">Kirim pengajuan</button>
    </form>
@endif

<p class="mt-4 small text-body-secondary">Belum tahu alurnya? <a href="{{ route('howto') }}">Baca cara menyewa</a>.</p>
@endsection
