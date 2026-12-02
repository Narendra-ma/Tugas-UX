@extends('layouts.app')
@section('title', 'Pengajuan')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 fw-bold mb-0">Pengajuan &amp; sewa</h1>
    <form method="GET" class="d-flex align-items-center gap-2">
        <label class="small text-body-secondary text-nowrap" for="statusFilter">Filter:</label>
        <select class="form-select" id="statusFilter" name="status" onchange="this.form.submit()">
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
    <div class="card mb-3 {{ $flagged ? 'border-danger border-2' : '' }}">
        <div class="card-body p-3 p-md-4">
            @if ($flagged)
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-3">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span><strong>Perhatian:</strong> plat atau nomor HP ini ada di catatan khusus (pernah diputus sepihak atau menunggak).</span>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">
                        <i class="bi bi-person-circle text-primary me-1"></i>
                        {{ $booking->user->name }} &middot; <span class="text-primary">Slot {{ $booking->slot->code }}</span>
                    </h2>
                    <div class="text-body-secondary mb-1">
                        <i class="bi bi-building me-1"></i> {{ $booking->slot->garage->name }} &middot;
                        <i class="bi bi-calendar3 ms-1 me-1"></i> {{ $booking->start_date->translatedFormat('d M Y') }} – {{ $booking->end_date->translatedFormat('d M Y') }}
                    </div>
                    <div class="mb-1">
                        <i class="bi bi-car-front me-1"></i> {{ $booking->plate }} ({{ $booking->car_type }}) &middot;
                        <i class="bi bi-telephone ms-1 me-1"></i> HP <strong>{{ $booking->user->phone }}</strong>
                    </div>
                    <div class="fw-bold fs-5">
                        Total: <span class="text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div>@include('partials.status-badge', ['booking' => $booking])</div>
            </div>

            @if (in_array($booking->status, ['menunggu_konfirmasi', 'menunggu_bayar', 'dibayar']))
                <div class="border-top pt-3 mt-2 d-flex flex-wrap align-items-center gap-2">
                    @if ($booking->status === 'menunggu_konfirmasi')
                        <form method="POST" action="{{ route('owner.bookings.accept', $booking) }}">
                            @csrf
                            <button class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i> Terima
                            </button>
                        </form>
                        <form class="d-flex flex-wrap gap-2" method="POST" action="{{ route('owner.bookings.reject', $booking) }}"
                              onsubmit="return confirm('Yakin tolak pengajuan ini?')">
                            @csrf
                            <select class="form-select w-auto" name="reason" required>
                                <option value="">Alasan penolakan</option>
                                <option>Mohon maaf, ukuran mobil tidak sesuai dengan kapasitas slot.</option>
                                <option>Mohon maaf, slot sedang tidak tersedia di tanggal tersebut.</option>
                                <option>Mohon maaf, saat ini kami belum bisa menerima pengajuan ini.</option>
                            </select>
                            <button class="btn btn-outline-danger">
                                <i class="bi bi-x-lg me-1"></i> Tolak
                            </button>
                        </form>
                    @endif

                    @if ($booking->status === 'menunggu_bayar')
                        @if ($booking->payment_proof_path)
                            <a class="btn btn-outline-primary" target="_blank" href="{{ route('files.proof', $booking) }}">
                                <i class="bi bi-receipt me-1"></i> Lihat bukti bayar
                            </a>
                        @else
                            <span class="badge bg-secondary-subtle text-body-secondary py-2 px-3">
                                <i class="bi bi-hourglass-split me-1"></i> Belum ada bukti bayar.
                            </span>
                        @endif
                        <form method="POST" action="{{ route('owner.bookings.pay', $booking) }}"
                              onsubmit="return confirm('Tandai sudah dibayar?')">
                            @csrf
                            <button class="btn btn-success">
                                <i class="bi bi-check2-circle me-1"></i> Tandai sudah dibayar
                            </button>
                        </form>
                    @endif

                    @if ($booking->status === 'dibayar')
                        <form method="POST" action="{{ route('owner.bookings.finish', $booking) }}"
                              onsubmit="return confirm('Tandai sewa selesai? Slot akan kembali kosong.')">
                            @csrf
                            <button class="btn btn-outline-secondary">
                                <i class="bi bi-flag-fill me-1"></i> Sewa selesai
                            </button>
                        </form>
                        <form class="d-flex flex-wrap gap-2" method="POST" action="{{ route('owner.bookings.terminate', $booking) }}"
                              onsubmit="return confirm('Akhiri sewa sepihak? Penyewa akan masuk catatan khusus.')">
                            @csrf
                            <input class="form-control w-auto" name="reason" placeholder="Alasan" required>
                            <input class="form-control w-auto" type="number" min="0" name="arrears_amount" placeholder="Tunggakan (Rp)" value="0" required>
                            <button class="btn btn-outline-danger">
                                <i class="bi bi-slash-circle me-1"></i> Akhiri sepihak
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="card p-4 text-center text-body-secondary">
        <i class="bi bi-inbox fs-1 mb-2"></i>
        <p class="mb-0">Belum ada pengajuan sewa.</p>
    </div>
@endforelse

<div class="mt-4">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection