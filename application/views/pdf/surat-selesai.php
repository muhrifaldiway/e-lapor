<?php date_default_timezone_set("Asia/Jakarta");
function tanggalIndonesia($tanggal)
{
    $nama_bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

    $pisah_tanggal = explode("-", $tanggal);

    $bulan_baru = explode("0", $pisah_tanggal[1]);

    if ($bulan_baru[0] == 0) {
        $bulan = $bulan_baru[1];
    } else if ($bulan_baru[1] == 0) {
        $bulan = array('10');
    } else {
        $bulan = $bulan_baru;
    }

    $tanggal_baru = $pisah_tanggal[2] . " " . $nama_bulan[$bulan[0]] . " " . $pisah_tanggal[0];

    return $tanggal_baru;
}

function hariIndonesia($hari)
{
    if ($hari == 'Monday') {
        return 'Senin';
    } else if ($hari == 'Tuesday') {
        return 'Selasa';
    } else if ($hari == 'Wednesday') {
        return 'Rabu';
    } else if ($hari == 'Thursday') {
        return 'Kamis';
    } else if ($hari == 'Friday') {
        return 'Jumat';
    } else if ($hari == 'Saturday') {
        return 'Sabtu';
    } else if ($hari == 'Sunday') {
        return 'Minggu';
    }
}
?>
<!DOCTYPE html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
</head><body style="margin: 0;padding: 0;font-size: 12px;font-family: Arial, Helvetica, sans-serif;">

    <div style="width: 80%;margin: 20px auto 0;">
        <div style="margin-right: -15px;margin-left: -15px;">
            <div style="text-align:center;">
                <img src="assets/user/img/surat-logo.png" style="width: 25%;">
                <h4>KEPOLISIAN NEGARA REPUBLIK INDONESIA
                    <br>DITLANTAS POLDA
                    <br>DAERAH SULAWESI TENGAH
                    <br>
                    <small style="margin-bottom: 20px;font-weight: 400;">Jalan Raja Moili No. 9 Palu 94111</small>
                </h4>
                <hr>
            </div>
        </div>
    </div>
    <div style="width: 80%;margin: 0 auto 20px;">
        <div style="text-align: center;">
            <h1 style="text-transform: uppercase;font-size: 24px;text-decoration: underline;font-weight: bold;margin-bottom: 0;">Surat tanda bukti kasus</h1>
        </div>
        <p>Pada hari <?= hariIndonesia($datainsiden['hari_lapor']); ?>, Tanggal <?= tanggalIndonesia(date('Y-m-d', $datainsiden['tanggal_lapor'])) ?> Jam <?= $datainsiden['jam_lapor'] ?>, telah dilaporkan ke kepolisian Ditlantas Polda Sulteng yang mengaku :</p>
        <table style="margin: 20px 0;">
            <tr>
                <td style="width: 200px;">NIK/SIM</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['pelapor'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Nomor Polisi</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['nomor_polisi'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Nama</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['nama'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Merk/Type</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['merek_kendaraan'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Jenis/Model</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['jenis'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Tahun Pembuatan</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['tahun_kendaraan'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Warna</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['warna_kendaraan'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Nomor Rangka</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['nomor_rangka'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Nomor Mesin</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['nomor_mesin'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Nomor BPKB</td>
                <td style="text-transform: uppercase;width: 350px;"> : <?= $datainsiden['nomor_bpkb'] ?></td>
            </tr>
            <tr>
                <td style="width: 200px;">Progress Kasus</td>
                <td style="text-transform: uppercase;width: 350px;"> : Progress Selesai (100%)</td>
            </tr>
        </table>
    </div>

    <div style="width: 80%;margin: 0 auto;">
        <div style="margin-right: -15px;margin-left: -15px;">
            <div style="position: relative;width: 100%;padding-right: 15px;padding-left: 15px;margin-left: 50%;max-width: 50%;text-align: center!important;">
                <p style="margin-bottom: 0;">Palu, <?= tanggalIndonesia(date("Y-m-d")); ?></p>
                <p>a.n KEPOLISIAN DITLANTAS POLDA SULTENG</p>
            </div>
        </div>
    </div>

    <table style="width: 100%;">
        <tr>
            <th style="width: 50%;">Pelapor</th>
            <th style="width: 50%;">Petugas Pelayanan</th>
        </tr>
        <tr>
            <th style="width: 50%;height:200px"><?= $datainsiden['nama'] ?></th>
            <th style="width: 50%;height:200px"><?= $datainsiden['nama_petugas'] ?></th>
        </tr>
    </table>
</body></html>