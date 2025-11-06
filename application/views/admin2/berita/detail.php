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
                Data Berita<strong> Berhasil</strong> di Ubah
                <?php $this->session->flashdata('ubah');?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>

    <?php endif;?>


    
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="row mt-3">
            <!-- DataTales Example -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">DAFTAR BERITA</h6>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead class="thead-dark">


                                <tr>
                                    <th class="text-center">JUDUL</th>
                                    <th class="text-center">GAMBAR</th>
                                    <th class="text-center">ALAMAT</th>
                                    <th class="text-center">TANGGAL</th>
                                    <th class="text-center">ISI</th>
                                 


                                </tr>

                            </thead>
                            <tfoot>
                                <tbody>
                                    
                                 <?php foreach($berita as $b) :?>

                                    <tr>
                                        
                                        <td class="text-left"><?= $b['judul'] ?></td>
                                        <td class="text-justify"><?= $b['gambar'] ?></td>
                                        <td class="text-justify"><?= $b['alamat'] ?></td>
                                        <td class="text-justify"><?= $b['tanggal'] ?></td>
                                        <td class="text-justify"><?= $b['isi'] ?>
                                        </td>
                                                                            
                                    </tr>

                                    <?php endforeach ?> 

                            </tfoot>

                            </tbody>

                        </table>

                        <button class="btn btn-primary" type="submit" name="keluar" onclick="history.back(-1)">Keluar</button>
                    </div>
                  
                </div>
            </div>
            
        </div>
    </div>
</div>
</div>
