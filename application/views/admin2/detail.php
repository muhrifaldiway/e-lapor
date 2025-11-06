<div class="container">
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card">

                <div class="card-header">
                    Featured
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?= $cetak['NIK']; ?> </h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?= $cetak['NAMA_LENGKAP']; ?></h6>
                    <p class="card-text"><?= $cetak['ALAMAT']; ?> </p>
                    <h6 class="card-subtitle mb-2 text-muted"><?= $cetak['JENIS_KELAMIN']; ?></h6>

                    <p class="card-text"><?= $cetak['TANGGAL']; ?> </p>

                    <a href="<?php echo base_url('Cetak/index'); ?>" class="btn btn-primary">Kembali</a>

                </div>
            </div>
        </div>


    </div>
</div>
</div>
