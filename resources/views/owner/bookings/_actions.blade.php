{{-- Tombol aksi sewa aktif. Jendela konfirmasi dikirim ke stack "modals" di layout. --}}
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#selesai-{{ $booking->id }}">
    Sewa selesai
</button>
<button type="button" class="btn btn-link text-danger ms-auto" data-bs-toggle="modal" data-bs-target="#putus-{{ $booking->id }}">
    Putus sewa
</button>

@push('modals')
<div class="modal fade" id="selesai-{{ $booking->id }}" tabindex="-1" aria-labelledby="selesai-judul-{{ $booking->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('owner.bookings.finish', $booking) }}">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="selesai-judul-{{ $booking->id }}">Tandai sewa selesai?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p>Sewa {{ $booking->user->name }} di slot {{ $booking->slot->code }} dinyatakan selesai dan slot kembali kosong.</p>
                <p class="mb-0 text-body-secondary">Penyewa tidak masuk catatan khusus.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Ya, sewa selesai</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="putus-{{ $booking->id }}" tabindex="-1" aria-labelledby="putus-judul-{{ $booking->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('owner.bookings.terminate', $booking) }}">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="putus-judul-{{ $booking->id }}">Putus sewa {{ $booking->user->name }}?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    Pakai ini hanya kalau penyewa melanggar atau menunggak. Nama, nomor HP, dan plat
                    penyewa akan masuk catatan khusus dan tidak bisa dibatalkan.
                </div>
                <div class="mb-3">
                    <label class="form-label" for="putus-alasan-{{ $booking->id }}">Alasan memutus sewa</label>
                    <input class="form-control" id="putus-alasan-{{ $booking->id }}" name="reason" maxlength="200" required>
                </div>
                <div>
                    <label class="form-label" for="putus-tunggakan-{{ $booking->id }}">Jumlah tunggakan (Rp)</label>
                    <input class="form-control" id="putus-tunggakan-{{ $booking->id }}" type="number" min="0" name="arrears_amount" value="0" required>
                    <div class="form-text">Isi 0 kalau tidak ada tunggakan.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">Ya, putus sewa</button>
            </div>
        </form>
    </div>
</div>
@endpush
