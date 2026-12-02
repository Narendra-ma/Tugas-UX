@extends('layouts.app')
@section('title', $garage->exists ? 'Ubah Garasi' : 'Tambah Garasi')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 fw-bold mb-0">
        <i class="bi bi-{{ $garage->exists ? 'pencil-square' : 'building-add' }} text-primary me-1"></i>
        {{ $garage->exists ? 'Ubah garasi' : 'Tambah garasi' }}
    </h1>
    <a class="btn btn-outline-secondary" href="{{ route('owner.garages.index') }}">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<form class="card p-3 p-md-4 mb-4" method="POST" enctype="multipart/form-data"
      action="{{ $garage->exists ? route('owner.garages.update', $garage) : route('owner.garages.store') }}">
    @csrf
    @if ($garage->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-medium" for="name">Nama garasi</label>
            <input class="form-control" id="name" name="name" value="{{ old('name', $garage->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium" for="city">Kota / kabupaten</label>
            <input class="form-control" id="city" name="city" value="{{ old('city', $garage->city) }}" required>
        </div>
        <div class="col-12">
            <label class="form-label fw-medium" for="address">Alamat</label>
            <input class="form-control" id="address" name="address" value="{{ old('address', $garage->address) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium" for="size_note">Ukuran / keterangan slot</label>
            <input class="form-control" id="size_note" name="size_note" value="{{ old('size_note', $garage->size_note) }}" placeholder="Muat 6 mobil, maks. ukuran MPV">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium" for="photo">Foto garasi (maks. 2 MB)</label>
            <input class="form-control" type="file" id="photo" name="photo" accept="image/*">
            @if ($garage->photo_path)
                <div class="form-text"><i class="bi bi-image me-1"></i> Foto saat ini sudah tersimpan. Unggah baru jika ingin mengganti.</div>
            @endif
        </div>
        <div class="col-12">
            <label class="form-label fw-medium" for="description">Deskripsi</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $garage->description) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-medium" for="price_daily">Harga per hari (Rp)</label>
            <input class="form-control" type="number" min="0" id="price_daily" name="price_daily" value="{{ old('price_daily', $garage->price_daily) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-medium" for="price_weekly">Harga per minggu (Rp)</label>
            <input class="form-control" type="number" min="0" id="price_weekly" name="price_weekly" value="{{ old('price_weekly', $garage->price_weekly) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-medium" for="price_monthly">Harga per bulan (Rp)</label>
            <input class="form-control" type="number" min="0" id="price_monthly" name="price_monthly" value="{{ old('price_monthly', $garage->price_monthly) }}" required>
        </div>
        @if ($garage->exists)
            <div class="col-12">
                <div class="form-check border rounded p-3 bg-body-tertiary">
                    <input class="form-check-input ms-0 me-2" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $garage->is_active))>
                    <label class="form-check-label fw-medium" for="is_active">Garasi aktif (tampil di pencarian)</label>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-4">
        <button class="btn btn-primary px-4">
            <i class="bi bi-check-lg me-1"></i> Simpan
        </button>
    </div>
</form>

@if ($garage->exists)
    <div class="card p-3 p-md-4">
        <h2 class="h5 fw-bold mb-3">
            <i class="bi bi-grid-3x3-gap-fill text-primary me-1"></i> Daftar Slot
        </h2>
        <div class="table-responsive mb-3">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Catatan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($garage->slots as $slot)
                    <tr>
                        <td class="fw-bold text-primary">{{ $slot->code }}</td>
                        <td>{{ $slot->note ?: '-' }}</td>
                        <td>
                            @if ($slot->is_active)
                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('owner.slots.toggle', $slot) }}"
                                  onsubmit="return confirm('Ubah status slot {{ $slot->code }}?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-repeat me-1"></i> {{ $slot->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-body-secondary py-3">Belum ada slot pada garasi ini.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <form class="row g-2 border-top pt-3" method="POST" action="{{ route('owner.slots.store', $garage) }}">
            @csrf
            <div class="col-md-3">
                <input class="form-control" name="code" placeholder="Kode, mis. A7" required>
            </div>
            <div class="col-md-6">
                <input class="form-control" name="note" placeholder="Catatan (opsional)">
            </div>
            <div class="col-md-3">
                <button class="btn btn-outline-primary w-100">
                    <i class="bi bi-plus-lg me-1"></i> Tambah slot
                </button>
            </div>
        </form>
    </div>
@endif
@endsection