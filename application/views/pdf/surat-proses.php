<?php
date_default_timezone_set("Asia/Jakarta");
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
function tanggalExpired($tanggal)
{
    $nama_bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

    $pisah_tanggal = explode("-", $tanggal);

    $bulan_baru = explode("0", $pisah_tanggal[1]);


    if ($bulan_baru[0] == 0) {
        $bulan = $bulan_baru[1];
    } else if ($pisah_tanggal[1] == 10) {
        $bulan = array('10');
    } else {
        $bulan = $bulan_baru;
    }

    $coba = array($bulan[0] + 1);
    if ($coba[0] == 13) {
        $coba[0] = 1;
        $tahun = $pisah_tanggal[0] + 1;
    } else {
        $tahun = $pisah_tanggal[0];
    }

    $tanggal_baru = $pisah_tanggal[2] . " " . $nama_bulan[$coba[0]] . " " . $tahun;

    return $tanggal_baru;
}
function hariIndonesia($hari)
{
    switch ($hari) {
        case 'Sun':
            $hari_ini = "Minggu";
            break;

        case 'Mon':
            $hari_ini = "Senin";
            break;

        case 'Tue':
            $hari_ini = "Selasa";
            break;

        case 'Wed':
            $hari_ini = "Rabu";
            break;

        case 'Thu':
            $hari_ini = "Kamis";
            break;

        case 'Fri':
            $hari_ini = "Jumat";
            break;

        case 'Sat':
            $hari_ini = "Sabtu";
            break;

        default:
            $hari_ini = "Tidak di ketahui";
            break;
    }

    return $hari_ini;
}
function getRomawi($bln)
{
    switch ($bln) {
        case 1:
            return "I";
            break;
        case 2:
            return "II";
            break;
        case 3:
            return "III";
            break;
        case 4:
            return "IV";
            break;
        case 5:
            return "V";
            break;
        case 6:
            return "VI";
            break;
        case 7:
            return "VII";
            break;
        case 8:
            return "VIII";
            break;
        case 9:
            return "IX";
            break;
        case 10:
            return "X";
            break;
        case 11:
            return "XI";
            break;
        case 12:
            return "XII";
            break;
    }
}
$bulan = date('n');
$romawi = getRomawi($bulan);
?>
<!DOCTYPE html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <style>
        html {
            margin: 0px;
        }
    </style>
</head><body style="margin: 0;padding: 0;font-size: 12px;font-family: Arial, Helvetica, sans-serif;text-align:justify">

    <div style="width: 80%;margin: 10px auto 0;font-size:14px;">
        <div style="width:50%;">
            <div style="text-align:center;">
                <h4>KEPOLISIAN NEGARA REPUBLIK INDONESIA
                    <br>DITLANTAS POLDA
                    <br>DAERAH SULAWESI TENGAH
                    <br>
                    <small style="margin-bottom: 20px;font-weight: 400;font-size:12px">Jalan Raja Moili No. 9 Palu 94111</small>
                </h4>
                <hr>
            </div>
        </div>
    </div>
    <div style="width: 80%;margin: 10px auto 0;">
        <div style="text-align: center;">
            <img src="assets/user/img/surat-log.png" style="padding: 10px;width: 75px;">
            <h1 style="text-transform: uppercase;font-size: 18px;text-decoration: underline;font-weight: bold;margin-bottom: 0;">Surat keterangan tanda lapor kehilangan</h1>
            <small style="font-size: 16px;text-transform: uppercase;">Nomor : B/<?= $datainsiden['nomor_surat'] ?>/<?= $romawi; ?>/Yan.1.2./<?= date('Y'); ?>/Ditlantas</small>
        </div>
        <p>Pada hari <?= hariIndonesia(date('D', $datainsiden['tanggal_lapor'])) ?>, tanggal <?= tanggalIndonesia(date('Y-m-d', $datainsiden['tanggal_lapor'])) ?> jam <?= $datainsiden['jam_lapor'] ?> WITA, telah dilaporkan ke kepolisian Ditlantas Polda Sulteng seoarang laki-laki / perempuan yang mengaku :</p>
        <table>
            <tr>
                <td style="width: 250px;">Id Pelapor</td>
                <td>: <?= $datainsiden['pelapor'] ?></td>
            </tr>
            <tr>
                <td style="width: 250px;">Nama</td>
                <td>: <?= $datainsiden['nama'] ?></td>
            </tr>
            <tr>
                <td style="width: 250px;">Tempat, Tanggal lahir</td>
                <td>: <?= $datainsiden['tempat_lahir'] ?>, <?= tanggalIndonesia($datainsiden['tanggal_lahir']) ?></td>
            </tr>
            <tr>
                <td style="width: 250px;">Jenis Kelamin</td>
                <td>: <?php if ($datainsiden['jenis_kelamin'] == 1) {
                            echo "Laki-Laki";
                        } else if ($datainsiden['jenis_kelamin'] == 2) {
                            echo "Perempuan";
                        } ?>
                </td>
            </tr>
            <tr>
                <td style="width: 250px;">Pekerjaan</td>
                <td>: <?= $datainsiden['pekerjaan'] ?></td>
            </tr>
            <tr>
                <td style="width: 250px;">Kewarganegaraan</td>
                <td>: <?= $datainsiden['kewarganegaraan'] ?></td>
            </tr>
            <tr>
                <td style="width: 250px;">Alamat</td>
                <td>: <?= $datainsiden['alamat'] ?></td>
            </tr>
        </table>
        <div style="margin-top: 0;">
            <p>Telah Melaporkan Kehilangan Barang-Barang Berharga / Surat Penting Antara lain : </p>
            <p>BPKB Jenis / Model : <?= $datainsiden['jenis'] ?>, Merk : <?= $datainsiden['merek_kendaraan'] ?>, Warna : <?= $datainsiden['warna_kendaraan'] ?>, Tahun : <?= $datainsiden['tahun_kendaraan'] ?>, NoPol : <?= $datainsiden['nomor_polisi'] ?>, No.Rangka : <?= $datainsiden['nomor_rangka'] ?>, No.Mesin : <?= $datainsiden['nomor_mesin'] ?>, STNK Atas Nama : <?= $datainsiden['nama_stnk'] ?>.</p>
            <table style="margin-bottom: 10px;">
                <tr>
                    <td style="width: 250px;">Diketahui Hilang</td>
                    <td>: Tanggal <?= tanggalIndonesia($datainsiden['tanggal_insiden']) ?></td>
                </tr>
                <tr>
                    <td style="width: 250px;">Di Sekitar</td>
                    <td>: <?= $datainsiden['tempat_insiden'] ?></td>
                </tr>
                <tr>
                    <td style="width: 250px;">Atas Kerugian</td>
                    <td>: <strong>Pelapor</strong></td>
                </tr>
                <tr>
                    <td style="width: 250px;">Alamat</td>
                    <td>: Tersebut Diatas</td>
                </tr>
            </table>
            <p>Sesuai dengan Laporan Kehilangan Nomor : B/<?= $datainsiden['nomor_surat'] ?>/<?= $romawi; ?>/Yan.1.2./<?= date('Y'); ?>/Ditlantas <br>
                Tanggal <strong><?= tanggalIndonesia(date('Y-m-d', $datainsiden['tanggal_lapor'])) ?></strong></p>
            <p>Surat Keterangan Ini Berlaku Sampai Tanggal : <strong><?= tanggalExpired(date('Y-m-d', $datainsiden['tanggal_lapor'])) ?></strong></p>
            <p>Demikian surat tanda lapor kehilangan kendaraan ini di buat dengan sebenarnya dan untuk digunakan
                sebagaimana mestinya</p>
        </div>
    </div>

    <table style="width: 80%;margin:20px auto">
        <tr>
            <th style="width: 50%;">Pelapor</th>
            <th style="width: 50%;">Palu, <?= tanggalIndonesia(date("Y-m-d")); ?> <br>
                a.n DIREKTUR LALU LINTAS POLDA SULAWESI TENGAH <br>
                KASUBDIT REGIDENT <br>
                U.b <br>
                KASI BPKB</th>
        </tr>
        <tr>
            <th style="width: 50%;height:150px"><?= $datainsiden['nama'] ?></th>
	    <!--  	
	    	<th style="width: 50%;height:150px"><strong><u><?= $datainsiden['nama_petugas'] ?></u></strong></th>
	    -->
	    <th style="width: 50%;height:150px"><strong><u>ADIRAWA PERMANA ANGGAWISASTRA A. MD, S.IK</u></strong></th>
        </tr>
    </table>
</body></html>