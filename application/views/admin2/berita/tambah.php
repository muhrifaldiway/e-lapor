<div class="container">

    <?php if($this->session->flashdata('flash') ) : ?>

    <div class="row-mt-3">
        <div class="col-md6">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Berita<strong> Berhasil</strong> di tambahkan
                <?php $this->session->flashdata('flash');?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>

    <?php elseif($this->session->flashdata('hapus') ) : ?>

    <div class="row-mt-3">
        <div class="col-md6">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Berita<strong> Berhasil</strong> di Hapus
                <?php $this->session->flashdata('hapus');?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>

    <?php elseif($this->session->flashdata('ubah') ) : ?>

    <div class="row-mt-3">
        <div class="col-md6">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Berita<strong> Berhasil</strong> di ubah
                <?php $this->session->flashdata('ubah');?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>

    <?php endif;?>


    <div class="container">
    <div class="row mt-3">
        <div class="col-md-10">

            <div class="card">
                <div class="card-header">

                   Tambah Data Berita

                </div>
                <div class="card-body">

                    <form action="" method="post">
                   
                        <div class="input-group mb-3">
                            <span class="input-group-text" >judul</span>
                            <input type="text" class="form-control" aria-describedby="basic-addon3"
                            name="judul" id="judul">
                        </div>

                        <div class="input-group mb-3">
                            <input type="file" class="form-control" name="gambar" id="gambar">
                            <label class="input-group-text" for="inputGroupFile02">Gambar</label>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text" >Alamat</span>
                            <input type="text" class="form-control" aria-describedby="basic-addon3"
                            name="alamat" id="alamat">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text" >Tanggal</span>
                            <input type="date" class="form-control"  aria-describedby="basic-addon3"
                            name="tanggal" id="tanggal">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text" >Isi</span>
                            <textarea class="form-control" rows="6" name="isi" id="isi"></textarea>
                        </div>
                        
                        <button type="submit" name="tambah" class="btn btn-primary
  					float-right">Post</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
</br>
</div>

