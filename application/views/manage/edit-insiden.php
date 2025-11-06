<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <form action="<?= base_url('manage/editdatainsiden') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $insiden['id_insiden']; ?>">
                <div class="form-group row">
                    <label for="status_detail" class="col-sm-4 col-form-label">Status</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="status_detail" name="status">
                            <?php if ($insiden['status'] == 0) { ?>
                                <option value="<?= $insiden['status']; ?>">Belum Di Proses</option>
                                <option value="1">Sedang Di Proses</option>
                                <option value="2">Sudah Di Proses</option>
                                <option value="3">Selesai Di Proses</option>
                            <?php } else if ($insiden['status'] == 1) { ?>
                                <option value="<?= $insiden['status']; ?>">Sedang Di Proses</option>
                                <option value="2">Sudah Di Proses</option>
                                <option value="3">Selesai Di Proses</option>
                            <?php } else if ($insiden['status'] == 2) { ?>
                                <option value="<?= $insiden['status']; ?>">Sudah Di Proses</option>
                                <option value="3">Selesai Di Proses</option>
                            <?php } else if ($insiden['status'] == 3) { ?>
                                <option value="<?= $insiden['status']; ?>">Selesai Di Proses</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="nomor_pelapor" class="col-sm-4 col-form-label">Nomor Identitas Pelapor</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nomor_pelapor" name="nomor_pelapor" value="<?= $insiden['pelapor']; ?>" readonly>
                    </div>
                </div>
                <?php if ($insiden['status'] < 3) { ?>
                    <div class="form-group row">
                        <label for="nama_pelapor" class="col-sm-4 col-form-label">Nama Pelapor</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_pelapor" name="nama_pelapor" value="<?= $insiden['nama']; ?>" readonly>
                        </div>
                    </div>
                <?php } ?>
                <div class="form-group row">
                    <label for="nomor_polisi" class="col-sm-4 col-form-label">Nomor Polisi</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nomor_polisi" name="nomor_polisi" value="<?= $insiden['nomor_polisi']; ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="tanggal_kejadian" class="col-sm-4 col-form-label">Tanggal Kejadian</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="tanggal_kejadian" name="tanggal_kejadian" value="<?= tanggalIndonesia($insiden['tanggal_insiden']); ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="jenis_kasus" class="col-sm-4 col-form-label">Jenis Kasus</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="jenis_kasus" name="jenis_kasus" value="<?= $insiden['jenis_kasus']; ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="nomor_rangka" class="col-sm-4 col-form-label">Nomor Rangka</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nomor_rangka" name="nomor_rangka" value="<?= $insiden['nomor_rangka']; ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="nomor_mesin" class="col-sm-4 col-form-label">Nomor Mesin</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nomor_mesin" name="nomor_mesin" value="<?= $insiden['nomor_mesin']; ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="nomor_bpkb" class="col-sm-4 col-form-label">Nomor BPKB</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nomor_bpkb" name="nomor_bpkb" value="<?= $insiden['nomor_bpkb']; ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="merek_kendaraan" class="col-sm-4 col-form-label">Merek Kendaraan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="merek_kendaraan" name="merek_kendaraan" value="<?= $insiden['merek_kendaraan']; ?>" readonly>
                    </div>
                </div>
                <?php if ($insiden['status'] < 3) { ?>
                    <div class="form-group row">
                        <div class="col-sm-4">Foto Identitas</div>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-4">
                                    <img src="<?= base_url('assets/user/img/identitas/') . $insiden['identitas']; ?>" class="img-thumbnail">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div class="form-group row">
                    <label for="jenis" class="col-sm-4 col-form-label">Jenis Kendaraan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="jenis" name="jenis" value="<?= $insiden['jenis']; ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="tahun_kendaraan" class="col-sm-4 col-form-label">Tahun Kendaraan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="tahun_kendaraan" name="tahun_kendaraan" value="<?= $insiden['tahun_kendaraan']; ?>" readonly>
                    </div>
                </div>
                <div id="form_selesai" style="display: none;">
                    <div class="form-group row">
                        <div class="col-sm-4">Foto Bukti Selesai</div>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-4">
                                    <img src="<?= base_url('assets/user/img/insiden/') . $insiden['gambar']; ?>" class="img-thumbnail">
                                </div>
                                <div class="col-sm-8">
                                    <div class="custom-file" id="file_input_custom">
                                        <input type="file" class="custom-file-input image" id="image" name="gambarBukti">
                                        <label class="custom-file-label image-label" for="image">Choose file</label>
                                    </div>
                                    <div class="invalid-feedback" id="image_error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-4">
                            <label for="keterangan">Keterangan</label>
                        </div>
                        <div class="col-sm-8">
                            <textarea class="form-control rounded-0" id="keterangan" name="keterangan" rows="5"><?= $insiden['keterangan']; ?></textarea>
                            <div class="invalid-feedback" id="keterangan_error"></div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-8 offset-4">
                        <a href="<?= base_url('manage/datainsiden'); ?>" class="btn btn-danger">Back</a>
                        <input type="submit" class="btn btn-primary" id="finish" value="Submit">
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->