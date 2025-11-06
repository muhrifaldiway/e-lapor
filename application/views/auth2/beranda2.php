<div class="container">

  <?php if($this->session->flashdata('flash') ) : ?>

  <div class="row-mt-3">
    <div class="col-md6">
      <div class="alert alert-success alert-dismissible fade show" 
      role="alert">
              Data<strong> Berhasil</strong> di tambahkan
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
              Data<strong> Berhasil</strong> di Hapus
              <?php $this->session->flashdata('hapus');?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
      </div>
    </div>  
  </div>

<?php elseif($this->session->flashdata('ganti') ) : ?>
<div class="row-mt-3">
    <div class="col-md6">
      <div class="alert alert-success alert-dismissible fade show" 
      role="alert">
              Data<strong> Berhasil</strong> di Ubah
              <?php $this->session->flashdata('ganti');?>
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
                <a href="<?php base_url('admin2/tambah_laporan'); ?>tambah_laporan"  > <i class="fas fa-folder-plus fa-2x"></i></a>
            </div>
        </div>

    </div>



<div class="container">
<h3 align="center" class="text-primary">Daftar Kendaraan Hilang</h3>
	<div class="table-responsive">

		<table class="table table-bordered table-striped table-hover">

		<?php foreach($Laporan as $lp) :?>

			<thead>
			
				<tr>
					<th>No mesin</th>
          <th>No rangka</th>
					<th>Merek Motor</th>
					<th>Warna</th>
          <th>Foto</th>
          <th>Tahun kendaraan</th>
          <th>keterangan</th>				
				</tr>
			</thead>
			<tbody>
				<tr>
					<td> <?= $lp['no_mesin'] ?></td>
					<td><?= $lp['no_rangka'] ?></td>
					<td><?= $lp['merek'] ?></td>
          <td><?= $lp['warna'] ?></td>
					<td><img src="image/<?= $lp['foto'];?>" width="100px" height="50px"></td>
					<td><?= $lp['tahun'] ?></td>
          <td>
          
          <a href="<?= base_url(); ?>beranda/hapus_laporan/<?= $lp['id']; ?>" class="badge badge-danger float-right" 

          onclick="return confirm('Anda_Yakin_Ingin_Hapus?');">Hapus

          <a href="<?= base_url(); ?>admin2/ubah_laporan/<?= $lp['id']; ?>" 

          class="badge badge-success float-right">ubah</a>



</a></td>
          
                    
                    
				</tr>
				
			</tbody>

			<?php endforeach ?>

		</table>
	</div>
    </div>