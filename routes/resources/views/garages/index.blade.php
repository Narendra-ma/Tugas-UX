@extends('layouts.app')
@section('title', 'Cari Garasi')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Cari garasi sewa</h1>
    <span class="text-body-secondary small">Temukan slot parkir aman di dekat Anda</span>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2">
        <div class="col-md-3">
            <label class="form-label fw-medium" for="city">Lokasi / kota</label>
            <input class="form-control" id="city" name="city" value="{{ request('city') }}" placeholder="Surabaya, Karangasem...">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-medium" for="min_price">Harga bulanan dari</label>
            <input class="form-control" type="number" min="0" step="10000" id="min_price" name="min_price" value="{{ request('min_price') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-medium" for="max_price">sampai</label>
            <input class="form-control" type="number" min="0" step="10000" id="max_price" name="max_price" value="{{ request('max_price') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-medium" for="start_date">Tanggal mulai</label>
            <input class="form-control" type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-medium" for="end_date">Tanggal selesai</label>
            <input class="form-control" type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse ($garages as $garage)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 overflow-hidden">
                @if ($garage->photo_path)
                    <img class="card-img-top garage-img" src="{{ asset('storage/'.$garage->photo_path) }}" alt="Foto {{ $garage->name }}">
                @else
                    <div class="card-img-top garage-img d-flex flex-column align-items-center justify-content-center text-body-secondary"
                         style="background: linear-gradient(135deg, rgba(180, 83, 9, 0.08), rgba(245, 158, 11, 0.16));">
                        <i class="bi bi-car-front-fill fs-1 text-primary opacity-75 mb-1"></i>
                        <span class="small">Belum ada foto</span>
                    </div>
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <h2 class="h5 card-title fw-bold mb-0">{{ $garage->name }}</h2>
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">
                            {{ $garage->active_slots_count }} slot
                        </span>
                    </div>
                    <p class="text-body-secondary mb-2">
                        <i class="bi bi-geo-alt-fill text-primary"></i> {{ $garage->city }}
                    </p>
                    <p class="fs-5 fw-bold text-primary mb-1">
                        Rp {{ number_format($garage->price_monthly, 0, ',', '.') }} <span class="fs-6 fw-normal text-body-secondary">/ bulan</span>
                    </p>
                    <p class="small text-body-secondary mb-0">
                        Rp {{ number_format($garage->price_daily, 0, ',', '.') }} / hari &middot;
                        Rp {{ number_format($garage->price_weekly, 0, ',', '.') }} / minggu
                    </p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3 pt-0">
                    <a class="btn btn-outline-primary w-100"
                       href="{{ route('garages.show', ['garage' => $garage, 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}">
                        <i class="bi bi-grid-3x3-gap me-1"></i> Lihat slot
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-4 text-center text-body-secondary">
                <i class="bi bi-search fs-2 mb-2"></i>
                <p class="mb-0">Tidak ada garasi yang cocok. Coba ubah filter.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $garages->links('pagination::bootstrap-5') }}</div>
@endsection