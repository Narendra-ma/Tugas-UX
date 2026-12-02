@php
    $color = [
        'menunggu_konfirmasi' => 'warning',
        'menunggu_bayar' => 'info',
        'dibayar' => 'success',
        'selesai' => 'secondary',
        'batal' => 'secondary',
        'ditolak' => 'danger',
        'diputus' => 'danger',
    ][$booking->status] ?? 'secondary';
    $late = $booking->isOverdue();
    $note = $booking->dueNote();
@endphp
@if ($late)
    <span class="badge text-bg-danger">{{ $note }}</span>
@else
    <span class="badge text-bg-{{ $color }}">{{ $booking->statusLabel() }}</span>
    @if ($note)<span class="badge text-bg-warning">{{ $note }}</span>@endif
@endif
