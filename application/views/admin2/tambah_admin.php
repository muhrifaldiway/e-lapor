<div class="container">
    <div class="row mt-3">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">

                    Tambah Data KTP-EL
                </div>
                <div class="card-body">

                    <form action="" method="post">

                        <div class="form-group">
                            <label for="NIK">N I K</label>
                            <input type="number" name="NIK" class="form-control" id="NIK">
                            <small id="emailHelp" class="form-text text-danger"><?= form_error('NIK'); ?></small>
                        </div>

                        <div class="form-group">
                            <label for="NAMA_LENGKAP">NAMA LENGKAP</label>
                            <input type="text" name="NAMA_LENGKAP" class="form-control" id="NAMA_LENGKAP">
                            <small id="emailHelp" class="form-text text-danger"><?= form_error('NAMA_LENGKAP'); ?></small>
                        </div>

                        <div class="form-group">
                            <label for="JENIS_KELAMIN">JENIS KELAMIN</label>
                            <select class="form-control" id="JENIS_KELAMIN" name="JENIS_KELAMIN">

                                <option></option>
                                <option>( L ) Laki-Laki</option>
                                <option>( P ) Perempuan</option>


                            </select>
                        </div>

                        <div class="form-group">
                            <label for="ALAMAT">DESA/KECAMATAN</label>
                            <input type="text" name="ALAMAT" class="form-control" id="ALAMAT">
                            <small id="emailHelp" class="form-text text-danger"><?= form_error('ALAMAT'); ?></small>
                        </div>

                        <div class="form-group">
                            <label for="TANGGAL">TANGGAL</label>
                            <input type="date" name="TANGGAL" class="form-control" id="TANGGAL">
                            <small id="emailHelp" class="form-text text-danger"></small>
                        </div>

                        <button type="submit" name="tambah" class="btn btn-info
  					float-right">SIMPAN</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
