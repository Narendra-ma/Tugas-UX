@extends('layouts.app')
@section('title', 'Pengajuan Saya')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Pengajuan saya</h1>
    <a class="btn btn-outline-primary" href="{{ route('garages.index') }}">
        <i class="bi bi-plus-lg me-1"></i> Ajukan sewa baru
    </a>
</div>

@forelse ($bookings as $booking)
    @php
        $step = match ($booking->status) {
            'menunggu_konfirmasi' => 1,
            'menunggu_bayar' => 2,
            'aktif', 'disetujui', 'lunas', 'selesai' => 3,
            default => 0,
        };
    @endphp

    <div class="card mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">
                        <i class="bi bi-building text-primary me-1"></i>
                        {{ $booking->slot->garage->name }} &middot; <span class="text-primary">Slot {{ $booking->slot->code }}</span>
                    </h2>
                    <div class="text-body-secondary mb-1">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $booking->start_date->translatedFormat('d M Y') }} – {{ $booking->end_date->translatedFormat('d M Y') }}
                        &middot; <i class="bi bi-car-front ms-1 me-1"></i> {{ $booking->plate }} ({{ $booking->car_type }})
                    </div>
                    <div class="fw-bold fs-5">
                        Total: <span class="text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div>@include('partials.status-badge', ['booking' => $booking])</div>
            </div>

            @if ($step > 0)
                <div class="border rounded p-3 mb-3 bg-body-tertiary">
                    <div class="row text-center g-2">
                        <div class="col-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold mb-1 {{ $step >= 1 ? 'bg-primary text-white' : 'bg-secondary-subtle text-body-secondary' }}"
                                 style="width: 34px; height: 34px;">
                                @if ($step > 1) <i class="bi bi-check-lg"></i> @else 1 @endif
                            </div>
                            <div class="small {{ $step >= 1 ? 'fw-bold' : 'text-body-secondary' }}">1. Diajukan</div>
                        </div>
                        <div class="col-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold mb-1 {{ $step >= 2 ? 'bg-primary text-white' : 'bg-secondary-subtle text-body-secondary' }}"
                                 style="width: 34px; height: 34px;">
                                @if ($step > 2) <i class="bi bi-check-lg"></i> @else 2 @endif
                            </div>
                            <div class="small {{ $step >= 2 ? 'fw-bold' : 'text-body-secondary' }}">2. Pembayaran</div>
                        </div>
                        <div class="col-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold mb-1 {{ $step >= 3 ? 'bg-success text-white' : 'bg-secondary-subtle text-body-secondary' }}"
                                 style="width: 34px; height: 34px;">
                                @if ($step >= 3) <i class="bi bi-check-lg"></i> @else 3 @endif
                            </div>
                            <div class="small {{ $step >= 3 ? 'fw-bold text-success' : 'text-body-secondary' }}">3. Aktif / Selesai</div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($booking->expires_at && in_array($booking->status, ['menunggu_konfirmasi', 'menunggu_bayar']))
                <div class="alert alert-warning d-flex align-items-center gap-2 py-2 px-3 mb-3">
                    <i class="bi bi-clock-history fs-5"></i>
                    <span class="small mb-0">
                        <strong>Batas waktu:</strong> {{ $booking->expires_at->translatedFormat('d M Y H:i') }}. Lewat dari itu pengajuan batal otomatis.
                    </span>
                </div>
            @endif

            @if ($booking->status === 'ditolak')
                <div class="alert alert-danger py-2 px-3 mb-0">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    <strong>Alasan penolakan:</strong> {{ $booking->reject_reason }}
                </div>
            @endif

            @if ($booking->status === 'menunggu_konfirmasi')
                <form class="mt-2" method="POST" action="{{ route('bookings.cancel', $booking) }}"
                      onsubmit="return confirm('Batalkan pengajuan ini?')">
                    @csrf
                    <button class="btn btn-outline-danger">
                        <i class="bi bi-x-lg me-1"></i> Batalkan pengajuan
                    </button>
                </form>
            @endif

            @if ($booking->status === 'menunggu_bayar')
                <div class="border border-primary-subtle rounded p-3 mt-2" style="background: rgba(180, 83, 9, 0.04);">
                    <p class="fw-semibold mb-2">
                        <i class="bi bi-upload text-primary me-1"></i>
                        Pemilik sudah menerima. Transfer lalu unggah bukti bayar (JPG, PNG, atau PDF, maks. 2 MB).
                    </p>
                    <form class="d-flex flex-wrap gap-2" method="POST" action="{{ route('bookings.proof', $booking) }}" enctype="multipart/form-data">
                        @csrf
                        <input class="form-control w-auto" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required>
                        <button class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah bukti
                        </button>
                    </form>
                    @if ($booking->payment_proof_path)
                        <div class="mt-2 small text-success-emphasis">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Bukti sudah terkirim, menunggu verifikasi.
                            <a class="fw-bold ms-1" href="{{ route('files.proof', $booking) }}" target="_blank">
                                <i class="bi bi-box-arrow-up-right"></i> Lihat bukti
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="card p-4 text-center text-body-secondary">
        <i class="bi bi-inbox fs-1 mb-2"></i>
        <p class="mb-2">Belum ada pengajuan sewa.</p>
        <div>
            <a class="btn btn-primary" href="{{ route('garages.index') }}">Cari garasi sekarang</a>
        </div>
    </div>
@endforelse

<div class="mt-4">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection