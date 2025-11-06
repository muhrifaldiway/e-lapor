<div class="row">
    <div class="col-sm-3 mt-4">
        <img src="<?= base_url('assets/user/img/insiden/') . $datainsiden['gambar']; ?>" class="img-thumbnail">
    </div>
    <div class="col-sm-9 mt-4">
        <div class="form-group">
            <textarea class="form-control" rows="5"><?= $datainsiden['keterangan']; ?></textarea>
        </div>
    </div>
    <div class="col-sm-12 mt-2">
        <a class="btn btn-primary" href="<?= base_url('home/suratselesai/') . $datainsiden['pelapor']; ?>">Download</a>
    </div>
</div>