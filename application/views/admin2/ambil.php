<div class="container">
    <div class="row mt-3">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">

                    ambil data KTP-e

                </div>
                <div class="card-body">

                    <form action="" method="post">

                        <div class="form-group">

                            <label for="NIK">NIK</label>
                            <input type="number" name="NIK" class="form-control" id="NIK
                            " value="<?= $cetak['NIK']; ?>" disabled>


                            <small class="form-text <tex></tex>t-danger"><?= form_error('NIK'); ?></small>
                        </div>


                        <div class="form-group">

                            <label for="NAMA_LENGKAP">NAMA LENGKAP</label>
                            <input type="text" name="NAMA_LENGKAP" class="form-control" id="NAMA_LENGKAP
                            " value="<?= $cetak['NAMA_LENGKAP']; ?>" disabled>


                            <small class="form-text <tex></tex>t-danger"><?= form_error('NAMA_LENGKAP'); ?></small>
                        </div>

                        <div class="form-group">

                            <label for="ALAMAT">ALAMAT</label>
                            <input type="text" name="ALAMAT" class="form-control" id="ALAMAT" value="<?= $cetak['ALAMAT']; ?>" disabled>


                            <small id="emailHelp" class="form-text text-danger"><?= form_error('ALAMAT'); ?></small>
                        </div>



                </div>
                </form>
            </div>
        </div>
    </div>
</div>






<div class="container">
    <div class="row mt-3">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">

                    Data ambil KTP-e

                </div>
                <div class="card-body">

                    <form action="" method="post">


                        <div class="form-group">

                            <label for="NAMA_LENGKAP">NAMA LENGKAP</label>
                            <input type="text" name="NAMA_LENGKAP" class="form-control" id="NAMA_LENGKAP
                            ">


                            <small class="form-text <tex></tex>t-danger"><?= form_error('NAMA_LENGKAP'); ?></small>
                        </div>

                        <div class="form-group">

                            <label for="ALAMAT">ALAMAT</label>
                            <input type="text" name="ALAMAT" class="form-control" id="ALAMAT">


                            <small id="emailHelp" class="form-text text-danger"><?= form_error('ALAMAT'); ?></small>
                        </div>



                        <div class="form-group">

                            <label for="TANGGAL">TANGGAL</label>
                            <input type="date" name="TANGGAL" class="form-control" id="TANGGAL" value="<?= $cetak['TANGGAL']; ?>">




                            <small id="emailHelp" class="form-text text-danger"></small>
                        </div>


                </div>

                <button type="submit" name="ubah" class="btn btn-primary
            float-right">Ubah Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
