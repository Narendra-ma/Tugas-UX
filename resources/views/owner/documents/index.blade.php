@extends('layouts.app')
@section('title', 'Surat')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Surat perjanjian &amp; berkas</h1>
    <a class="btn btn-outline-primary" href="{{ route('agreement.template') }}" target="_blank">Templat surat perjanjian</a>
</div>

<h2 class="h5">Arsip per slot</h2>
<div class="row g-2 mb-2">
    @foreach ($slots as $slot)
        <div class="col-6 col-md-4 col-lg-2">
            <a class="card text-decoration-none h-100 {{ (string) $slotId === (string) $slot->id ? 'border-primary' : '' }}"
               href="{{ route('owner.documents.index', ['slot' => $slot->id]) }}">
                <div class="card-body text-center py-3">
                    <div class="h5 mb-0">{{ $slot->code }}</div>
                    <div class="small text-body-secondary">{{ $counts[$slot->id] ?? 0 }} berkas</div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@if ($slotId)<p><a href="{{ route('owner.documents.index') }}">Tampilkan semua slot</a></p>@endif

<div class="card card-body mb-4 small">
    <strong>Setelah sewa selesai dan tidak diperpanjang</strong>
    <ul class="mb-0 mt-1">
        <li>Surat perjanjian dan bukti bayar disimpan permanen sebagai bukti kedua pihak. Berkas ini tidak bisa dihapus.</li>
        <li>Foto KTP atau STNK dihapus otomatis {{ \App\Models\Document::PURGE_DAYS }} hari setelah sewa ditandai selesai, karena berisi data pribadi.</li>
        <li>Penyewa yang diputus sepihak: foto identitasnya tidak dihapus otomatis, supaya pemilik masih punya data untuk menagih tunggakan. Hapus sendiri kalau sudah tidak perlu.</li>
    </ul>
</div>

<form class="card card-body mb-4" method="POST" action="{{ route('owner.documents.store') }}" enctype="multipart/form-data">
    @csrf
    <h2 class="h5">Unggah surat baru</h2>
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label" for="booking_id">Penyewa</label>
            <select class="form-select" id="booking_id" name="booking_id" required>
                <option value="">Pilih penyewa</option>
                @foreach ($bookings as $b)
                    <option value="{{ $b->id }}">{{ $b->user->name }} - {{ $b->plate }} - Slot {{ $b->slot->code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="category">Kategori</label>
            <select class="form-select" id="category" name="category" required>
                @foreach (\App\Models\Document::CATEGORIES as $key => $name)
                    <option value="{{ $key }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="file">Foto / PDF (maks. 4 MB)</label>
            <input class="form-control" type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">Unggah</button>
        </div>
    </div>
</form>

<form class="row g-2 mb-3" method="GET">
    @if ($slotId)<input type="hidden" name="slot" value="{{ $slotId }}">@endif
    <div class="col-md-5">
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari nama penyewa, plat, atau kode slot">
    </div>
    <div class="col-md-4">
        <select class="form-select" name="category">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Document::CATEGORIES as $key => $name)
                <option value="{{ $key }}" @selected($category === $key)>{{ $name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>

<table class="table align-middle">
    <thead><tr><th>Penyewa</th><th>Slot</th><th>Kategori</th><th>Berkas</th><th>Diunggah</th><th>Penyimpanan</th></tr></thead>
    <tbody>
    @forelse ($documents as $doc)
        <tr>
            <td>{{ $doc->booking->user->name }}<br><span class="small text-body-secondary">{{ $doc->booking->plate }}</span></td>
            <td>{{ $doc->booking->slot->code }}</td>
            <td>{{ \App\Models\Document::CATEGORIES[$doc->category] ?? $doc->category }}</td>
            <td><a href="{{ route('files.document', $doc) }}">{{ $doc->original_name }}</a></td>
            <td>{{ $doc->created_at->translatedFormat('d M Y') }}<br><span class="small text-body-secondary">oleh {{ $doc->uploaded_by === 'tenant' ? 'penyewa' : 'pemilik' }}</span></td>
            <td>
                @if ($doc->isPermanent())
                    <span class="badge text-bg-success">Permanen</span>
                @else
                    @if ($doc->purgeOn())<div class="small mb-1">Dihapus {{ $doc->purgeOn()->translatedFormat('d M Y') }}</div>@endif
                    <form method="POST" action="{{ route('owner.documents.destroy', $doc) }}" onsubmit="return confirm('Hapus berkas ini? Tidak bisa dikembalikan.')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-body-secondary">Belum ada surat.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $documents->links('pagination::bootstrap-5') }}
@endsection
