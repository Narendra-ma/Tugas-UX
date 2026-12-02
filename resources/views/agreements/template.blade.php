@php
    $blank = '.............................';
    $v = fn ($x) => filled($x) ? $x : $blank;
    $garage = $booking?->slot->garage;
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Perjanjian Sewa Garasi</title>
    <style>
        body { font: 17px/1.7 Georgia, 'Times New Roman', serif; color: #111; background: #eef0ec; margin: 0; }
        .bar { max-width: 820px; margin: 0 auto; padding: 14px 18px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: space-between; font-family: system-ui, sans-serif; font-size: 15px; }
        .bar a, .bar button { min-height: 44px; padding: 0 18px; border-radius: 10px; border: 2px solid #0f5c63; background: #0f5c63; color: #fff; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
        .bar a.alt { background: none; color: #0f5c63; }
        .paper { max-width: 820px; margin: 0 auto 40px; background: #fff; padding: 56px 64px; box-shadow: 0 2px 12px rgba(0,0,0,.12); }
        h1 { text-align: center; font-size: 22px; margin: 0 0 4px; text-transform: uppercase; }
        .no { text-align: center; margin-bottom: 24px; }
        h2 { font-size: 17px; text-align: center; margin: 22px 0 4px; }
        p, li { margin: 4px 0; text-align: justify; }
        table.who td { padding: 1px 10px 1px 0; vertical-align: top; }
        .sign { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 34px; text-align: center; }
        .box { height: 90px; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font: 13px system-ui, sans-serif; border: 1px dashed #aaa; }
        .note { font: 14px/1.5 system-ui, sans-serif; background: #fdf0d8; color: #6b3c00; padding: 12px 16px; border-radius: 10px; margin-bottom: 22px; }
        @media (max-width: 640px) { .paper { padding: 28px 20px; } .sign { grid-template-columns: 1fr; } }
        @media print { body { background: #fff; } .bar, .note { display: none; } .paper { box-shadow: none; padding: 0; max-width: none; } }
    </style>
</head>
<body>
<div class="bar">
    <a class="alt" href="javascript:history.back()">Kembali</a>
    <button type="button" onclick="window.print()">Cetak atau simpan PDF</button>
</div>
<article class="paper">
    <div class="note">
        Ini templat umum, bukan nasihat hukum. Isi bagian yang masih titik-titik, cetak 2 rangkap, tempel materai Rp10.000 di tanda tangan, lalu tanda tangani. Pemilik dan penyewa masing-masing menyimpan satu asli. Kalau tidak bisa bertemu, kirim asli lewat kurir dan unggah foto atau scan-nya di halaman Pengajuan Saya.
    </div>

    <h1>Surat Perjanjian Sewa Garasi</h1>
    <div class="no">Nomor: {{ $booking ? 'GS/'.str_pad($booking->id, 4, '0', STR_PAD_LEFT).'/'.$booking->created_at->format('Y') : $blank }}</div>

    <p>Pada hari ini {{ $booking ? now()->translatedFormat('l, d F Y') : $blank }}, yang bertanda tangan di bawah ini:</p>
    <table class="who">
        <tr><td colspan="3"><b>Pihak Pertama (Pemilik)</b></td></tr>
        <tr><td>Nama</td><td>:</td><td>{{ $v($garage?->owner->name) }}</td></tr>
        <tr><td>Alamat garasi</td><td>:</td><td>{{ $v($garage?->address) }}</td></tr>
        <tr><td>No. HP</td><td>:</td><td>{{ $v($garage?->owner->phone) }}</td></tr>
        <tr><td colspan="3" style="padding-top:10px"><b>Pihak Kedua (Penyewa)</b></td></tr>
        <tr><td>Nama</td><td>:</td><td>{{ $v($booking?->user->name) }}</td></tr>
        <tr><td>No. KTP</td><td>:</td><td>{{ $blank }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>{{ $blank }}</td></tr>
        <tr><td>No. HP</td><td>:</td><td>{{ $v($booking?->user->phone) }}</td></tr>
    </table>
    <p>Kedua pihak sepakat membuat perjanjian sewa garasi dengan ketentuan berikut.</p>

    <h2>Pasal 1 &ndash; Objek sewa</h2>
    <p>Pihak Pertama menyewakan satu slot garasi nomor <b>{{ $v($booking?->slot->code) }}</b> di {{ $v($garage?->name) }} kepada Pihak Kedua untuk kendaraan <b>{{ $v($booking?->car_type) }}</b> dengan plat nomor <b>{{ $v($booking?->plate) }}</b>. Slot hanya boleh dipakai untuk kendaraan tersebut.</p>

    <h2>Pasal 2 &ndash; Jangka waktu</h2>
    <p>Sewa berlaku {{ $booking ? strtolower(\App\Models\Booking::PERIODS[$booking->period] ?? '') : $blank }}, mulai {{ $booking ? $booking->start_date->translatedFormat('d F Y') : $blank }} sampai {{ $booking ? $booking->end_date->translatedFormat('d F Y') : $blank }}. Perpanjangan dibicarakan paling lambat 7 hari sebelum masa sewa berakhir.</p>

    <h2>Pasal 3 &ndash; Biaya dan pembayaran</h2>
    <p>Biaya sewa sebesar <b>{{ $booking ? $rp($booking->total_price) : $blank }}</b>, dibayar lewat transfer ke rekening Pihak Pertama dan dibuktikan dengan bukti transfer. Pembayaran berikutnya dilakukan paling lambat pada tanggal jatuh tempo.</p>

    <h2>Pasal 4 &ndash; Hak dan kewajiban</h2>
    <ol>
        <li>Pihak Pertama menyediakan slot yang bersih dan aman serta menjaga fasilitas garasi.</li>
        <li>Pihak Kedua memarkir kendaraan dengan rapi, menjaga kebersihan, dan tidak menyimpan barang berbahaya.</li>
        <li>Pihak Kedua tidak boleh memindahkan hak sewa kepada pihak lain.</li>
        <li>Barang berharga di dalam kendaraan menjadi tanggung jawab Pihak Kedua.</li>
    </ol>

    <h2>Pasal 5 &ndash; Keterlambatan dan pemutusan</h2>
    <p>Jika pembayaran terlambat, Pihak Pertama mengingatkan Pihak Kedua. Jika Pihak Kedua mengakhiri sewa sebelum waktunya atau meninggalkan tunggakan, tunggakan tetap harus dilunasi dan dicatat oleh Pihak Pertama.</p>

    <h2>Pasal 6 &ndash; Data pribadi</h2>
    <p>Pihak Kedua mengizinkan Pihak Pertama mencatat identitas dan plat kendaraan untuk keperluan sewa ini. Foto identitas dihapus 30 hari setelah sewa selesai. Surat perjanjian dan bukti bayar disimpan sebagai bukti kedua pihak.</p>

    <h2>Pasal 7 &ndash; Penutup</h2>
    <p>Perselisihan diselesaikan secara musyawarah. Perjanjian dibuat 2 rangkap bermaterai cukup, masing-masing dipegang oleh satu pihak dan sama-sama berlaku sebagai asli.</p>

    <div class="sign">
        <div>Pihak Pertama<div class="box">Materai</div><b>{{ $v($garage?->owner->name) }}</b></div>
        <div>Pihak Kedua<div class="box">Materai</div><b>{{ $v($booking?->user->name) }}</b></div>
    </div>
</article>
</body>
</html>
