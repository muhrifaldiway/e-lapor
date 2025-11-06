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
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <style>
        html {
            margin: 0px;
        }
    </style>
</head>

<body style="margin: 0;padding: 0;font-size: 12px;font-family: Arial, Helvetica, sans-serif;">

    <div style="width: 80%;margin: 10px auto 0;">
        <div style="width:60%;">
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
            <table>
                <tr>
                    <td style="width: 80px;">Nomor</td>
                    <td>: B/<?= $datainsiden['nomor_surat'] ?>/<?= $romawi; ?>/Yan.1.2./<?= date('Y'); ?>/Ditlantas</td>
                </tr>
                <tr>
                    <td style="width: 80px;">Klasifikasi</td>
                    <td>: Biasa</td>
                </tr>
                <tr>
                    <td style="width: 80px;">Lampiran</td>
                    <td>: -</td>
                </tr>
                <tr>
                    <td style="width: 80px;">Perihal</td>
                    <td>: <strong><u>Pemblokiran Kendaraan Bermotor</u></strong></td>
                </tr>
            </table>
        </div>
        <div style="margin-left: 80%;max-width: 20%;position:absolute;top:100px">
            <p>Palu, <?= tanggalIndonesia(date("Y-m-j")); ?></p>
            <div style="padding: 20px 0;">
                <p>Yth. Kepada <br>
                    Direktur Reskrimum <br>
                    Polda Sulawesi Tengah <br>
                </p>
                <p>Di</p>
                <p><u>Palu</u></p>
            </div>
        </div>
    </div>
    <div style="width: 80%;margin: 10px auto 0;">
        <p style="text-align:justify;">1. Rujukan</p>
        <ol type="a" style="text-align:justify;">
            <li style="padding: 5px 0;margin: 5px 0;">Petunjuk Lapangan Kaporli No. Pol : Juklap/156/II/1993 tanggal 1
                Februari 1993
                tentang pemblokiran STNK
                dan BPKB bagian satuan fungsi lalu lintas</li>
            <li style="padding: 5px 0;margin: 5px 0;">Surat Tanda Terima Laporan Pengaduan Nomor :
                STTL-ADUAN/<?= $datainsiden['nomor_surat'] ?>/<?= getRomawi($bulan_surat_dua) ?>/<?= date('Y'); ?>/SPK/I/SEKTOR PALTIM, Tanggal <?= tanggalIndonesia($datainsiden['tanggal_insiden']) ?> tentang terjadinya suatu peristiwa yang
                diduga sebagai tindak pidana "PENCURIAN" terhadap 1 (satu) unit <?= $datainsiden['jenis'] ?> merk <em><?= $datainsiden['merek_kendaraan'] ?></em> dengan
                nomor polisi DN 717 EH</li>
            <li style="padding: 5px 0;margin: 5px 0;">Surat Direktur Reskrimun Polda Sulawesi Tengah Nomor :
                B/<?= $datainsiden['nomor_surat'] ?>/<?= $romawi; ?>/YAN 1.2.1/<?= date('Y'); ?>/Ditreskimum tanggal <?= tanggalIndonesia($datainsiden['tanggal_insiden']) ?> tentang permohonan Pemblokiran Surat Kendaraan
            </li>
        </ol>
        <p style="text-align:justify;">2. Sehubungan dengan rujukan tersebut diatas, disampaikan kepada Dir bahwa telah dilaksanakan proses blokir
            kendaraan hilang yang identitas <?= $datainsiden['jenis'] ?> sebagai berikut:</p>
        <table style="margin-bottom: 20px;">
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
        </table>
        <p style="text-align:justify;">3. Proses pembukaan blokir kendaraan hilang akan dilaksanakan apabila ada permintaan resmi kepada Direktur
            Lalu Lintas Polda Sulawesi Tengah. Up. Kasubdit Regident</p>
        <p>4. Demikian menjadi maklum</p>
        <p style="font-style:italic;text-transform:uppercase;font-size: 10px;text-align:justify;">Catatan : barang siapa dengan sengaja
            memberikan
            keterangan palsu, maka di ancam dengan penjara
            selama-lamanya 7 (tujuh) tahun karena melanggar pasal 242 ayat 1 kuhp pidana</p>
    </div>

    <div style="width: 80%;margin: 10px auto 0;">
        <div style="margin-right: -15px;margin-left: -15px;">
            <div style="position: relative;width: 100%;padding-right: 15px;padding-left: 15px;margin-left: 50%;max-width: 50%;text-align: center!important;">
                <p>a.n DIREKTUR LALU LINTAS POLDA SULAWESI TENGAH <br>
                    KASUBDIT REGIDENT <br>
                    U.b <br>
                    KASI BPKB
                </p>
                <p style="margin-top: 40px;text-transform:uppercase;"><strong><u>ADIRAWA PERMANA ANGGAWISASTRA A. MD, S.IK</u></strong></p>
            </div>
        </div>
    </div>
</body>

</html>