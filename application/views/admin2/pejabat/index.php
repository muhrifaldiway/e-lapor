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
                <a href="<?php base_url('admin2/tambah_pejabat'); ?>tambah_pejabat"  > <i class="fas fa-book fa-2x"></i></a>
            </div>
        </div>

    </div>

<div class="row mt-3">
    <div class="col-md-6">
      
      <form action="" method="post">
        
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Cari Data Berita" name="keyword" autocomplete="off" autofocus>
        
        <div class="input-group-append">
    <button class="btn btn-primary" type="submit">Cari</button>
  </div>
</div>
      </form>
    </div>
  </div>
  

<div class="row mt-3">
  <div class="col-md-12">
    <h3>Daftar Berita</h3>
      <ul class="list-group">

        <?php foreach($Pejabat as $p) :?>
        
        <li class="list-group-item">

          <?= $p['nama'] ?>


          <a href="<?= base_url(); ?>admin2/hapus_pejabat/<?= $p['id']; ?>" 

              class="badge badge-danger float-right" 

              onclick="return confirm('Anda_Yakin_Ingin_Hapus?');">Hapus

            </a>

          <a href="<?= base_url(); ?>admin2/ubah_pejabat/<?= $p['id']; ?>" 

              class="badge badge-success float-right">ubah

            </a>
            

          <a href="<?= base_url(); ?>admin2/detail_pejabat/<?= $p['id']; ?>" 

              class="badge badge-primary float-right">detail

            </a>

          
        
        </li>
           
        <?php endforeach ?>

      </ul>
      
      <ul class="list-group">
      </ul>

      <ul class="list-group"> 
      </ul>
  </div>
</div>
 

</div>          

</div>
      
