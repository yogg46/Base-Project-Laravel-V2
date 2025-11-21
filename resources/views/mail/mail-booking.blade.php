<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Layanan Pinjam Ruang Pemerintah Kota Surakarta</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px;">
    <h2 style="color: #333; margin-bottom: 10px;">
        Halo, {{ $name }}
    </h2>
    <p style="color: #555; font-size: 14px;">
        Anda mengajukan permohonan pinjam ruang dengan rincian sebagai berikut :
    </p>
    <p style="color: #555; font-size: 14px;">
        <table>
            <tr>
                <td style="width:150px">Kode Booking</td>
                <td>:</td>
                <td><span style="font-size: 18px"><strong>{{ $kd_booking }}</strong></span></td>
            </tr>
            <tr>
                <td style="width:150px">Nama Ruang</td>
                <td>:</td>
                <td>{{ $ruang }}</td>
            </tr>
            <tr>
                <td style="width:150px">Lokasi Ruang</td>
                <td>:</td>
                <td>{{ $alamat }}</td>
            </tr>
            <tr>
                <td style="width:150px">Tanggal Pinjam</td>
                <td>:</td>
                <td>{{ $tanggal_pinjam }}</td>
            </tr>
            <tr>
                <td style="width:150px">Waktu Pinjam</td>
                <td>:</td>
                <td>{{ $waktu_pinjam }}</td>
            </tr>
            <tr>
                <td style="width:150px">Acara</td>
                <td>:</td>
                <td>{{ $acara }}</td>
            </tr>
            <tr>
                <td style="width:150px">Jumlah Peserta</td>
                <td>:</td>
                <td>{{ $jml_peserta }}</td>
            </tr>
            <tr>
                <td style="width:150px">Catatan</td>
                <td>:</td>
                <td>{{ $catatan == null ? '-' : $catatan }}</td>
            </tr>
            <tr>
                <td style="width:150px">Status Permohonan</td>
                <td>:</td>
                <td><span style="font-size: 18px"><strong>{{ $status }}</strong></span></td>
            </tr>
            <tr>
                <td style="width:150px">Instansi Pengguna</td>
                <td>:</td>
                <td>{{ $instansi_pengguna }}</td>
            </tr>
        </table>
    </p>
    <p style="color: #555; font-size: 14px;">
        Permohonan anda sedang kami proses, silahkan pantau email secara berkala.
    </p>
    <p style="color: #555; font-size: 14px;">
        Hormat Kami,
    </p>
    <p style="color: #555; font-size: 14px;">
        <strong>Pengelola Layanan</strong>
    </p>
</body>
</html>
