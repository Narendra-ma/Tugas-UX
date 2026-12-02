@extends('layouts.app')
@section('title', $garage->name)
@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-3 h-100">
            @if ($garage->photo_path)
                <img class="img-fluid rounded mb-3" src="{{ asset('storage/'.$garage->photo_path) }}" alt="Foto {{ $garage->name }}">
            @else
                <div class="rounded mb-3 d-flex flex-column align-items-center justify-content-center text-body-secondary"
                     style="height: 200px; background: linear-gradient(135deg, rgba(180, 83, 9, 0.08), rgba(245, 158, 11, 0.16));">
                    <i class="bi bi-car-front-fill fs-1 text-primary opacity-75 mb-1"></i>
                    <span class="small">Belum ada foto garasi</span>
                </div>
            @endif

            <h1 class="h3 fw-bold mb-1">{{ $garage->name }}</h1>
            <p class="text-body-secondary mb-2">
                <i class="bi bi-geo-alt-fill text-primary"></i> {{ $garage->address }}, {{ $garage->city }}
            </p>

            @if ($garage->size_note)
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-3 py-2">
                        <i class="bi bi-rulers me-1"></i> {{ $garage->size_note }}
                    </span>
                </div>
            @endif

            @if ($garage->description)
                <p class="mb-3">{{ $garage->description }}</p>
            @endif

            <div class="border rounded p-3 mb-3">
                <div class="fw-bold mb-2"><i class="bi bi-tag-fill text-primary me-1"></i> Daftar Tarif Sewa</div>
                <table class="table table-sm mb-0">
                    <tr><td class="text-body-secondary">Harian</td><td class="text-end fw-semibold">Rp {{ number_format($garage->price_daily, 0, ',', '.') }}</td></tr>
                    <tr><td class="text-body-secondary">Mingguan</td><td class="text-end fw-semibold">Rp {{ number_format($garage->price_weekly, 0, ',', '.') }}</td></tr>
                    <tr class="border-0"><td class="text-body-secondary border-0">Bulanan</td><td class="text-end fw-bold text-primary border-0">Rp {{ number_format($garage->price_monthly, 0, ',', '.') }}</td></tr>
                </table>
            </div>

            <p class="small text-body-secondary mb-0">
                <i class="bi bi-person-badge me-1"></i> Pemilik: <strong>{{ $garage->owner->name }}</strong>
            </p>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-3 mb-4">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-calendar-check text-primary me-1"></i> Cek Ketersediaan Slot</h2>
            <form method="GET" class="row g-2 mb-3">
                <div class="col">
                    <label class="form-label" for="start_date">Cek slot dari</label>
                    <input class="form-control" type="date" id="start_date" name="start_date" value="{{ $start }}">
                </div>
                <div class="col">
                    <label class="form-label" for="end_date">sampai</label>
                    <input class="form-control" type="date" id="end_date" name="end_date" value="{{ $end }}">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-outline-primary">Cek</button>
                </div>
            </form>

            @php
                $badge = ['tersedia' => 'success', 'menunggu' => 'warning', 'terisi' => 'danger'];
                $label = ['tersedia' => 'Tersedia', 'menunggu' => 'Menunggu', 'terisi' => 'Terisi'];
            @endphp

            <div class="row g-2">
                @foreach ($garage->slots as $slot)
                    @php $status = $slot->displayStatus(); @endphp
                    <div class="col-4 col-md-3">
                        <div class="border rounded p-2 text-center h-100 {{ $status === 'tersedia' ? 'slot-pick' : '' }}"
                             @if($status === 'tersedia') style="cursor: pointer;" data-slot-id="{{ $slot->id }}" title="Klik untuk memilih slot {{ $slot->code }}" @endif>
                            <div class="fw-bold">{{ $slot->code }}</div>
                            <span class="badge text-bg-{{ $badge[$status] }}">{{ $label[$status] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @guest
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-1"></i>
                <a href="{{ route('login') }}" class="fw-bold">Masuk</a> atau <a href="{{ route('register') }}" class="fw-bold">daftar</a> dulu untuk mengajukan sewa.
            </div>
        @else
            @if (auth()->user()->isOwner())
                <div class="alert alert-secondary">
                    <i class="bi bi-shield-lock me-1"></i> Akun pemilik tidak bisa mengajukan sewa.
                </div>
            @else
                <div class="card p-3">
                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-pencil-square text-primary me-1"></i> Ajukan sewa</h2>
                    <form method="POST" action="{{ route('bookings.store', $garage) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="slot_id">Slot</label>
                            <select class="form-select" id="slot_id" name="slot_id" required>
                                <option value="">Pilih slot</option>
                                @foreach ($garage->slots as $slot)
                                    @if ($slot->displayStatus() === 'tersedia')
                                        <option value="{{ $slot->id }}" @selected(old('slot_id') == $slot->id)>{{ $slot->code }}{{ $slot->note ? ' - '.$slot->note : '' }}</option>
                                    @endif
                                @endforeach
                            </select>
                            <div class="form-text">Hanya slot yang kosong di tanggal yang dicek di atas.</div>
                        </div>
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
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="period">Hitungan harga</label>
                                <select class="form-select" id="period" name="period" required>
                                    @foreach (\App\Models\Booking::PERIODS as $key => $name)
                                        <option value="{{ $key }}" @selected(old('period', 'monthly') === $key)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="b_start">Mulai</label>
                                <input class="form-control" type="date" id="b_start" name="start_date" value="{{ old('start_date', $start) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="b_end">Selesai</label>
                                <input class="form-control" type="date" id="b_end" name="end_date" value="{{ old('end_date', $end) }}" required>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3 bg-body-tertiary d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-body-secondary">Perkiraan total biaya</div>
                                <div class="small text-body-secondary" id="estDetail">Pilih tanggal mulai &amp; selesai</div>
                            </div>
                            <div class="h4 fw-bold text-primary mb-0" id="estTotal">Rp 0</div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="agree" name="agree" value="1">
                            <label class="form-check-label" for="agree">
                                Saya setuju dengan Syarat &amp; Ketentuan dan mengizinkan pemilik menyimpan data identitas serta plat kendaraan saya.
                            </label>
                        </div>
                        <button class="btn btn-primary w-100">Kirim pengajuan</button>
                    </form>
                </div>

                <script>
                    (function () {
                        const rates = {
                            daily: {{ (int) $garage->price_daily }},
                            weekly: {{ (int) $garage->price_weekly }},
                            monthly: {{ (int) $garage->price_monthly }}
                        };
                        const periodEl = document.getElementById('period');
                        const startEl = document.getElementById('b_start');
                        const endEl = document.getElementById('b_end');
                        const totalEl = document.getElementById('estTotal');
                        const detailEl = document.getElementById('estDetail');
                        const slotSelect = document.getElementById('slot_id');

                        document.querySelectorAll('.slot-pick').forEach(el => {
                            el.addEventListener('click', () => {
                                if (slotSelect) {
                                    slotSelect.value = el.dataset.slotId;
                                    slotSelect.focus();
                                }
                            });
                        });

                        function updateEstimate() {
                            if (!startEl.value || !endEl.value) return;
                            const s = new Date(startEl.value);
                            const e = new Date(endEl.value);
                            const diffDays = Math.floor((e - s) / 86400000) + 1;
                            if (diffDays <= 0) {
                                totalEl.textContent = 'Rp 0';
                                detailEl.textContent = 'Tanggal selesai harus setelah tanggal mulai';
                                return;
                            }
                            const p = periodEl.value;
                            let units = diffDays;
                            let unitLabel = 'hari';
                            if (p === 'weekly') {
                                units = Math.max(1, Math.ceil(diffDays / 7));
                                unitLabel = 'minggu';
                            } else if (p === 'monthly') {
                                units = Math.max(1, Math.ceil(diffDays / 30));
                                unitLabel = 'bulan';
                            }
                            const total = units * (rates[p] || 0);
                            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
                            detailEl.textContent = diffDays + ' hari (' + units + ' ' + unitLabel + ')';
                        }

                        [periodEl, startEl, endEl].forEach(el => el && el.addEventListener('change', updateEstimate));
                        updateEstimate();
                    })();
                </script>
            @endif
        @endguest
    </div>
</div>
@endsection