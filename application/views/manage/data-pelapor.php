<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pelapor</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nomor Identitas</th>
                            <th>Nama</th>
                            <th>No Telepon</th>
                            <th>Identitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($pelapor as $_pelapor) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $_pelapor['nomor_identitas']; ?></td>
                                <td><?= $_pelapor['nama_pelapor']; ?></td>
                                <td><?= $_pelapor['nomor_telepon']; ?></td>
                                <td width="100"><img src="<?= base_url('assets/user/img/identitas/') . $_pelapor['foto_identitas']; ?>" class="img-thumbnail photo_kandidat"></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->