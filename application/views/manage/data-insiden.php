<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Insiden</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nomor Identitas Pelapor</th>
                            <th>Tanggal lapor</th>
                            <th>Tanggal Kejadian</th>
                            <th>Jenis Kasus</th>
                            <th>Jenis Kendaraan</th>
                            <th>Nomor Polisi</th>
                            <th>Tahun Kendaraan</th>
                            <th>Warna Kendaraan</th>
                            <th>Merk/Tipe</th>
                            <th>Tempat Kejadian</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($insiden as $_insiden) :
                            if ($_insiden['is_active'] == 1) { ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $_insiden['pelapor']; ?></td>
                                    <td><?= tanggalIndonesia(date('Y-m-d', $_insiden['tanggal_lapor'])) ?></td>
                                    <td><?= tanggalIndonesia($_insiden['tanggal_insiden']) ?></td>
                                    <td><?= $_insiden['jenis_kasus']; ?></td>
                                    <td><?= $_insiden['jenis']; ?></td>
                                    <td><?= $_insiden['nomor_polisi']; ?></td>
                                    <td><?= $_insiden['tahun_kendaraan']; ?></td>
                                    <td><?= $_insiden['warna_kendaraan']; ?></td>
                                    <td><?= $_insiden['merek_kendaraan']; ?></td>
                                    <td><?= $_insiden['tempat_insiden']; ?></td>
                                    <td><?php
                                        if ($_insiden['status'] == 0) {
                                            echo "Belum Diproses";
                                        } else if ($_insiden['status'] == 1) {
                                            echo "Sedang Proses";
                                        } else if ($_insiden['status'] == 2) {
                                            echo "Sudah Proses";
                                        } else if ($_insiden['status'] == 3) {
                                            echo "Selesai Proses";
                                        } ?></td>
                                    <td>
                                        <?php if ($_insiden['status'] == 3) { ?>
                                            <a href="<?= base_url('manage/editinsiden/') . $_insiden['id_insiden']; ?>" class="badge badge-success">Detail</a>
                                            <a href="<?= base_url('manage/deleteinsidenselesai/') . $_insiden['id_insiden']; ?>?pelapor=<?= $_insiden['pelapor']; ?>" class="badge badge-danger">Delete</a>
                                        <?php } else { ?>
                                            <a href="<?= base_url('manage/editinsiden/') . $_insiden['id_insiden']; ?>" class="badge badge-success">Edit</a>
                                        <?php } ?>
                                        <?php if ($_insiden['status'] == 0) { ?>
                                            <a href="<?= base_url('manage/deleteinsiden/') . $_insiden['id_insiden']; ?>?pelapor=<?= $_insiden['pelapor']; ?>" class="badge badge-danger">Delete</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php }
                        endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Insiden Selesai</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTableDua" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nomor Identitas Pelapor</th>
                            <th>Tanggal lapor</th>
                            <th>Tanggal Kejadian</th>
                            <th>Jenis Kasus</th>
                            <th>Jenis Kendaraan</th>
                            <th>Nomor Polisi</th>
                            <th>Tahun Kendaraan</th>
                            <th>Warna Kendaraan</th>
                            <th>Merk/Tipe</th>
                            <th>Tempat Kejadian</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($insiden as $_insiden) :
                            if ($_insiden['is_active'] == 0) {
                        ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $_insiden['pelapor']; ?></td>
                                    <td><?= tanggalIndonesia(date('Y-m-d', $_insiden['tanggal_lapor'])) ?></td>
                                    <td><?= tanggalIndonesia($_insiden['tanggal_insiden']) ?></td>
                                    <td><?= $_insiden['jenis_kasus']; ?></td>
                                    <td><?= $_insiden['jenis']; ?></td>
                                    <td><?= $_insiden['nomor_polisi']; ?></td>
                                    <td><?= $_insiden['tahun_kendaraan']; ?></td>
                                    <td><?= $_insiden['warna_kendaraan']; ?></td>
                                    <td><?= $_insiden['merek_kendaraan']; ?></td>
                                    <td><?= $_insiden['tempat_insiden']; ?></td>
                                    <td><?php
                                        if ($_insiden['status'] == 0) {
                                            echo "Belum Diproses";
                                        } else if ($_insiden['status'] == 1) {
                                            echo "Sedang Proses";
                                        } else if ($_insiden['status'] == 2) {
                                            echo "Sudah Proses";
                                        } else if ($_insiden['status'] == 3) {
                                            echo "Selesai Proses";
                                        } ?></td>
                                    <td>
                                        <?php if ($_insiden['status'] == 3) { ?>
                                            <a href="<?= base_url('manage/editinsiden/') . $_insiden['id_insiden']; ?>" class="badge badge-success">Detail</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php }
                        endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->