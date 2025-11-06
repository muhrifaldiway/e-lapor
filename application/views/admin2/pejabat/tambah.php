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
        <div class="col-md-8">

            <div class="card">
                <div class="card-header">

                   Tambah Data Berita

                </div>
                <div class="card-body">

                    <form action="" method="post">
                   
                    <div class="mb-3">
                    <label for="nama" name="nama" class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" id="nama" >
                    </div>

                    <div class="mb-3">
                    <label for="alamat" name="alamat" class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" id="alamat" >
                    </div>

                    <div class="mb-3">
                    <label for="tanggal" name="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal" >
                    </div>

                    <div class="form-group">
                    <label for="foto"> Masukan Foto</label>
                    <div id="foto"></div>
                    <input id="foto" type="file" name="foto"  />
                    </div>

                    <div class="mb-3">
                    <label for="jabatan" name="jabatan" class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" id="jabatan" >
                    </div>

                     <div class="mb-3">
                    <label for="suku" name="suku" class="form-label">Suku</label>
                    <input type="text" name="suku" class="form-control" id="suku" >
                    </div>    

                    <div class="mb-3">
                    <label for="kesatuan" name="kesatuan" class="form-label">Kesatuan</label>
                    <input type="text" name="kesatuan" class="form-control" id="kesatuan" >
                    </div>
                  
						
                    <div class="form-group">
                            <label for="agama">Agama</label>
                            <select class="form-control" id="agama" name="agama">

                                <option></option>
                                <option>Islam</option>
                                <option>Kristen</option>                                
                                <option>Hindu</option>
                                <option>Budha</option>


                            </select>
                        </div>

                        <button type="submit" name="tambah" class="btn btn-primary
  					float-right">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
</br>
</div>

