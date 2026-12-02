@extends('layouts.app')
@section('title', 'Pengajuan Saya')
@section('content')
<h1 class="h3 mb-3">Pengajuan saya</h1>

@forelse ($bookings as $booking)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <h2 class="h5 mb-1">{{ $booking->slot->garage->name }} &middot; Slot {{ $booking->slot->code }}</h2>
                    <div class="text-body-secondary">
                        {{ $booking->start_date->translatedFormat('d M Y') }} - {{ $booking->end_date->translatedFormat('d M Y') }}
                        &middot; {{ $booking->plate }} ({{ $booking->car_type }})
                    </div>
                    <div>Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                </div>
                <div>@include('partials.status-badge', ['booking' => $booking])</div>
            </div>

            @if ($booking->expires_at && in_array($booking->status, ['menunggu_konfirmasi', 'menunggu_bayar']))
                @php
                    $labelBatas = $booking->status === 'menunggu_konfirmasi'
                        ? 'Sisa waktu respon pemilik'
                        : 'Sisa waktu pembayaran';
                @endphp
                <p class="small text-warning-emphasis mt-2 mb-0">
                    {{ $labelBatas }}:
                    <strong class="js-countdown font-monospace"
                            data-deadline="{{ $booking->expires_at->toIso8601String() }}"
                            data-expired-text="Waktu habis">
                        {{ $booking->expires_at->diffForHumans() }}
                    </strong>
                    ({{ $booking->expires_at->translatedFormat('d M Y H:i') }}). Lewat dari itu pengajuan batal otomatis.
                </p>
            @endif

            @if ($booking->status === 'ditolak')
                <p class="mt-2 mb-0">Alasan penolakan: {{ $booking->reject_reason }}</p>
            @endif

            @if ($booking->status === 'menunggu_konfirmasi')
                <form class="mt-3" method="POST" action="{{ route('bookings.cancel', $booking) }}"
                      onsubmit="return confirm('Batalkan pengajuan ini?')">
                    @csrf
                    <button class="btn btn-outline-danger">Batalkan pengajuan</button>
                </form>
            @endif

            @if ($booking->status === 'menunggu_bayar')
                <p class="mt-3 mb-2">Pemilik sudah menerima. Transfer lalu unggah bukti bayar (JPG, PNG, atau PDF, maks. 2 MB).</p>
                <form class="d-flex flex-wrap gap-2" method="POST" action="{{ route('bookings.proof', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <input class="form-control w-auto" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required>
                    <button class="btn btn-primary">Unggah bukti</button>
                </form>
                @if ($booking->payment_proof_path)
                    <p class="small mt-2 mb-0">Bukti sudah terkirim, menunggu verifikasi.
                        <a href="{{ route('files.proof', $booking) }}" target="_blank">Lihat bukti</a></p>
                @endif
            @endif
        </div>
    </div>
@empty
    <p class="text-body-secondary">Belum ada pengajuan. <a href="{{ route('garages.index') }}">Cari garasi</a></p>
@endforelse

{{ $bookings->links('pagination::bootstrap-5') }}

<script>
document.addEventListener('DOMContentLoaded', function () {
    function renderCountdowns() {
        const now = Date.now();

        document.querySelectorAll('.js-countdown[data-deadline]').forEach(function (el) {
            const target = Date.parse(el.dataset.deadline);
            if (Number.isNaN(target)) return;

            const diffMs = target - now;
            if (diffMs <= 0) {
                el.textContent = el.dataset.expiredText || 'Waktu habis';
                return;
            }

            const totalSeconds = Math.floor(diffMs / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            const hms = [hours, minutes, seconds]
                .map(function (unit) { return String(unit).padStart(2, '0'); })
                .join(':');

            el.textContent = days > 0 ? `${days} hari ${hms}` : hms;
        });
    }

    renderCountdowns();
    setInterval(renderCountdowns, 1000);
});
</script>
@endsection