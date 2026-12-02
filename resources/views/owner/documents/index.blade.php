@extends('layouts.app')
@section('title', 'Surat')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Surat perjanjian &amp; berkas</h1>
    <span class="text-body-secondary small">Arsip dokumen penyewa &amp; kontrak</span>
</div>

<form class="card p-3 p-md-4 mb-4" method="POST" action="{{ route('owner.documents.store') }}" enctype="multipart/form-data">
    @csrf
    <h2 class="h5 fw-bold mb-3">
        <i class="bi bi-file-earmark-plus-fill text-primary me-1"></i> Unggah surat baru
    </h2>
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label fw-medium" for="booking_id">Penyewa</label>
            <select class="form-select" id="booking_id" name="booking_id" required>
                <option value="">Pilih penyewa</option>
                @foreach ($bookings as $b)
                    <option value="{{ $b->id }}">{{ $b->user->name }} - {{ $b->plate }} - Slot {{ $b->slot->code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium" for="category">Kategori</label>
            <select class="form-select" id="category" name="category" required>
                @foreach (\App\Models\Document::CATEGORIES as $key => $name)
                    <option value="{{ $key }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium" for="file">Foto / PDF (maks. 4 MB)</label>
            <input class="form-control" type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah
            </button>
        </div>
    </div>
</form>

<div class="card p-3 mb-4">
    <form class="row g-2" method="GET">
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
        <div class="col-md-3">
            <button class="btn btn-outline-primary w-100">
                <i class="bi bi-search me-1"></i> Cari
            </button>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Penyewa</th>
                    <th>Slot</th>
                    <th>Kategori</th>
                    <th>Berkas</th>
                    <th class="pe-3">Diunggah</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($documents as $doc)
                <tr>
                    <td class="ps-3">
                        <div class="fw-bold">{{ $doc->booking->user->name }}</div>
                        <div class="small text-body-secondary">
                            <i class="bi bi-car-front me-1"></i>{{ $doc->booking->plate }}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">
                            {{ $doc->booking->slot->code }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-secondary-subtle text-body-emphasis">
                            {{ \App\Models\Document::CATEGORIES[$doc->category] ?? $doc->category }}
                        </span>
                    </td>
                    <td>
                        <a class="fw-medium text-decoration-none" href="{{ route('files.document', $doc) }}" target="_blank">
                            <i class="bi bi-file-earmark-text-fill text-primary me-1"></i>{{ $doc->original_name }}
                        </a>
                    </td>
                    <td class="pe-3 text-body-secondary">
                        <i class="bi bi-calendar3 me-1"></i>{{ $doc->created_at->translatedFormat('d M Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-body-secondary py-4">
                        <i class="bi bi-folder2-open fs-2 d-block mb-1"></i>
                        Belum ada surat yang diunggah.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $documents->links('pagination::bootstrap-5') }}</div>
@endsection