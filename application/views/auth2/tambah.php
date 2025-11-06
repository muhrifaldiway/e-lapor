<div class="container">
	<div class="row mt-3">
		<div class="col-md-6">
			
			<div class="card">
  				<div class="card-header">
  					
  					tambah data kendaraan hilang

  				</div>
  			<div class="card-body">

  				<form action="" method="post">
					
					<div class="form-group">
    					<label for="no_mesin">No mesin</label>
    					<input type="text" name="no_mesin" class="form-control" id="no_mesin">
    					<small id="emailHelp" class="form-text text-danger"><?= form_error('no_mesin'); ?></small>
  					</div>

					<div class="form-group">
    					<label for="no_rangka">No rangka</label>
    					<input type="text" name="no_rangka" class="form-control" id="no_rangka">
    					<small id="emailHelp" class="form-text text-danger"><?= form_error('no_rangka'); ?></small>
  					</div>		
					
					<div class="form-group">
              <label for="merek">Merek motor</label>
              <input type="text" name="merek" class="form-control" id="merek">
              <small id="emailHelp" class="form-text text-danger"><?= form_error('merek'); ?></small>
            </div>    

            <div class="form-group">
              <label for="warna">Warna</label>
              <input type="text" name="warna" class="form-control" id="warna">
              <small id="emailHelp" class="form-text text-danger"><?= form_error('warna'); ?></small>
            </div>  

            <div class="form-group">
			<label for="foto"> Masukan Foto Kendaraan</label>
                        <div id="foto"></div>
                        <input id="foto" type="file" name="foto"  />
                             </div>

          <div class="form-group">
              <label for="tahun">Tahun kendaraan</label>
              <input type="date" name="tahun" class="form-control" id="tahun">
              <small id="emailHelp" class="form-text text-danger"></small>
            </div>    

  					<button type="submit" name="simpan" class="btn btn-primary
  					float-right">Simpan</button>		
			</form>
  		</div>
	</div>
			
		</div>
	</div>
</div>	