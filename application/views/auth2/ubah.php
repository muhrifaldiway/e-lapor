<div class="container">
  <div class="row mt-3">
    <div class="col-md-6">
      
      <div class="card">
          <div class="card-header">
            
            Form ubah data lapor

          </div>
        <div class="card-body">

          <form action="" method="post">

            <input type="hidden"  name="id" value="<?= $laporan['id']; ?>">
            


            <div class="form-group">
              
              <label for="no_mesin">No mesin</label>
              <input type="text" name="no_mesin" class="form-control" id="no_mesin"
              

              value="<?= $laporan['no_mesin']; ?>">
              

              <small class="form-text text-danger"><?= form_error('no_mesin'); ?></small>
            </div>    


          <div class="form-group">
              
              <label for="no_rangka">No rangka</label>
              <input type="text" name="no_rangka" class="form-control" id="no_rangka"
              

              value="<?= $laporan['no_rangka']; ?>">
              

              <small class="form-text text-danger"><?= form_error('no_rangka'); ?></small>
            </div>    
          
            <div class="form-group">
              
              <label for="merek">Merek</label>
              <input type="text" name="merek" class="form-control" id="merek"
              

              value="<?= $laporan['merek']; ?>">
              

              <small id="emailHelp" class="form-text text-danger"><?= form_error('merek'); ?></small>
            </div>    

          <div class="form-group">
              
              <label for="warna">Warna</label>
              <input type="text" name="warna" class="form-control" id="warna"
              

              value="<?= $laporan['warna']; ?>">
              

              <small id="emailHelp" class="form-text text-danger"><?= form_error('warna'); ?></small>
            </div>    
          
            <div class="form-group">
			<label for="foto"> Masukan Foto Kendaraan</label>
                        <div id="foto"></div>
                        <input id="foto" type="file" name="foto" 
                        
                        value="images/<?= $laporan['foto']; ?>" >

                             </div>
          
          <div class="form-group">
              
              <label for="tahun">Tahun kendaraan</label>
              <input type="date" name="tahun" class="form-control" id="tahun"
              

              value="<?= $laporan['tahun']; ?>">
              

              <small id="emailHelp" class="form-text text-danger"></small>
            </div>
            
            
            <button type="submit" name="ubah_laporan" class="btn btn-primary">Ubah Data</button>
            <button class="btn btn-secondary" type="submit" name="keluar" onclick="history.back(-1)">Keluar
                </button>   
                
      </form>
      </div>
  </div>
      
    </div>
  </div>
</div>  