<div class="container">

  <?php if($this->session->flashdata('flash') ) : ?>

  <div class="row-mt-3">
    <div class="col-md6">
      <div class="alert alert-success alert-dismissible fade show" 
      role="alert">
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
      <div class="alert alert-success alert-dismissible fade show" 
      role="alert">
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
      <div class="alert alert-success alert-dismissible fade show" 
      role="alert">
              Data Berita<strong> Berhasil</strong> di Ubah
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

                    Berita

                </div>
                <div class="card-body">

                    <form action="" method="post">

                        <input type="hidden" name="NIK" value="<?= $berita['id']; ?>">

                        

                        <div class="input-group mb-3">
                            <span class="input-group-text" >judul</span>
                            <input type="text" class="form-control" aria-describedby="basic-addon3"
                            name="judul" id="judul" value="<?= $berita['judul']; ?>"">

                            <small class="form-text <tex></tex>t-danger"><?= form_error('judul'); ?></small>
                        </div>

                        <div class="input-group mb-3">
                            <input type="file" class="form-control" name="gambar" id="gambar"  >
                            <label class="input-group-text" for="inputGroupFile02">Gambar</label>

                            <small class="form-text <tex></tex>t-danger"><?= form_error('gambar'); ?></small>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text" >Alamat</span>
                            <input type="text" class="form-control" aria-describedby="basic-addon3"
                            name="alamat" id="alamat" value="<?= $berita['alamat']; ?>">

                        </div>
                        <small class="form-text <tex></tex>t-danger"><?= form_error('alamat'); ?></small>

                        <div class="input-group mb-3">
                            <span class="input-group-text" >Tanggal</span>
                            <input type="date" class="form-control"  aria-describedby="basic-addon3"
                            name="tanggal" id="tanggal" >

                        </div>
                        

                        <div class="input-group mb-3">
                            <span class="input-group-text" >Isi</span>
                            <textarea  class="form-control" rows="7" name="isi" id="isi" ><?= $berita['isi']; ?></textarea>
                            
                            
                        </div>
                        <small class="form-text <tex></tex>t-danger"><?= form_error('isi'); ?></small>
               
                <button class="btn btn-primary" type="submit" name="ubah_berita">Post</button>
                <button class="btn btn-secondary" type="submit" name="keluar" action="<?= base_url('berita'); ?>">Keluar
                </button>
                
            
           
                    </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
