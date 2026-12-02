@extends('layouts.app')
@section('title', 'Pengajuan')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Pengajuan &amp; sewa</h1>
    <form method="GET" class="d-flex gap-2">
        <select class="form-select" name="status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Models\Booking::STATUS_LABELS as $key => $name)
                <option value="{{ $key }}" @selected($status === $key)>{{ $name }}</option>
            @endforeach
        </select>
    </form>
</div>

@forelse ($bookings as $booking)
    @php
        $flagged = in_array($booking->plate, $flags['plates']) || in_array($booking->user->phone, $flags['phones']);
    @endphp
    <div class="card mb-3 {{ $flagged ? 'border-danger' : '' }}">
        <div class="card-body">
            @if ($flagged)
                <div class="alert alert-danger py-2">
                    Perhatian: plat atau nomor HP ini ada di catatan khusus (pernah diputus sepihak atau menunggak).
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <h2 class="h5 mb-0">{{ $booking->user->name }} &middot; Slot {{ $booking->slot->code }}</h2>
                <div>@include('partials.status-badge', ['booking' => $booking])</div>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-4">Garasi</dt>
                <dd class="col-sm-8">{{ $booking->slot->garage->name }}</dd>
                <dt class="col-sm-4">Nomor HP penyewa</dt>
                <dd class="col-sm-8"><a href="tel:{{ $booking->user->phone }}">{{ $booking->user->phone }}</a></dd>
                <dt class="col-sm-4">Kendaraan</dt>
                <dd class="col-sm-8">{{ $booking->plate }} ({{ $booking->car_type }})</dd>
                <dt class="col-sm-4">Masa sewa</dt>
                <dd class="col-sm-8">{{ $booking->start_date->translatedFormat('d M Y') }} sampai {{ $booking->end_date->translatedFormat('d M Y') }}</dd>
                <dt class="col-sm-4">Jatuh tempo</dt>
                <dd class="col-sm-8">{{ $booking->end_date->translatedFormat('d F Y') }}</dd>
                <dt class="col-sm-4">Total sewa</dt>
                <dd class="col-sm-8">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                <dt class="col-sm-4">Status bayar</dt>
                <dd class="col-sm-8 mb-0">{{ $booking->paymentLabel() }}</dd>
            </dl>

            <div class="d-flex flex-wrap gap-2 mt-3">
                @if ($booking->status === 'menunggu_konfirmasi')
                    <form method="POST" action="{{ route('owner.bookings.accept', $booking) }}">
                        @csrf
                        <button class="btn btn-success">Terima</button>
                    </form>
                    @include('owner.bookings._reject')
                @endif

                @if ($booking->status === 'menunggu_bayar')
                    @if ($booking->payment_proof_path)
                        <a class="btn btn-outline-primary" target="_blank" href="{{ route('files.proof', $booking) }}">Lihat bukti bayar</a>
                    @else
                        <span class="align-self-center text-body-secondary">Belum ada bukti bayar.</span>
                    @endif
                    <form method="POST" action="{{ route('owner.bookings.pay', $booking) }}"
                          onsubmit="return confirm('Tandai sudah dibayar?')">
                        @csrf
                        <button class="btn btn-success">Tandai sudah dibayar</button>
                    </form>
                @endif

                @if ($booking->status === 'dibayar')
                    @include('owner.bookings._actions')
                @endif
            </div>
        </div>
    </div>
@empty
    <p class="text-body-secondary">Belum ada pengajuan.</p>
@endforelse

{{ $bookings->links('pagination::bootstrap-5') }}
@endsection
