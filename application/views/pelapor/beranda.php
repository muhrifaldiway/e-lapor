<div class="site-blocks-cover overlay" style="background-image: url(<?= base_url('assets/user/'); ?>img/ditlantas.jpeg);" data-aos="fade" id="home-section">

    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-8 text-center text-uppercase">
                <h1 class="letter-2">Ditlantas Polda Sulteng</h1>
                <p>Kepolisian Daerah Sulawesi Tengah</p>
                <button type="button" class="btn btn-primary mt-3" data-toggle="modal" data-target="#kirimData">
                    Lapor Insiden
                </button>
                <button type="button" class="btn btn-danger mt-3 ml-2" data-toggle="modal" data-target="#cekData">
                    Cek Insiden
                </button>
                <div class="mt-2">
                    <?= $this->session->flashdata('message'); ?>
                </div>
            </div>
            <div class="col-md-4 img-hero">
                <img src="<?= base_url('assets/user/'); ?>img/logo.png" alt="logo ditlantas" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="kirimData" tabindex="-1" role="dialog" aria-labelledby="kirimDataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-11 text-center p-0 mb-2">
                            <div class="card px-0 pt-4 pb-0 mb-3">
                                <h2 id="heading">Kirim Data Insiden</h2>
                                <ul id="progressbar" class="p-0 mt-3">
                                    <li class="active" id="account"><strong>Data Pelapor</strong></li>
                                    <li id="personal"><strong>Data BPKB/STNK</strong></li>
                                    <li id="payment"><strong>Data TKP</strong></li>
                                </ul>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" id="progress_regis" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <br>
                                <?php
                                $attributes = array('name' => 'frmRegistration', 'id' => 'msform');
                                echo form_open_multipart('', $attributes);
                                ?>
                                <fieldset id="account-field">
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-7">
                                                <h2 class="fs-title">Data Pelapor</h2>
                                            </div>
                                            <div class="col-5">
                                                <h2 class="steps">Step 1 - 3</h2>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12 form-group">
                                                <label for="nomor_pelapor">NIK / SIM</label>
                                                <input type="number" name="nomor_pelapor" class="form-control" placeholder="NIK / Nomor SIM" id="nomor_pelapor">
                                                <small id="nomor_pelapor_error" class="form-text text-muted err-form"></small>
                                                <small id="nomor_pelapor_validation" class="form-text text-muted"></small>
                                            </div>
                                        </div>
                                        <div id="data_personal" style="display: none;">
                                            <div class="row">
                                                <div class="col-lg-12 form-group">
                                                    <label for="fullname_pelapor">Nama Lengkap</label>
                                                    <input type="text" name="fullname_pelapor" id="fullname_pelapor" class="form-control" placeholder="Nama Lengkap" onkeyup="lettersOnly(this)">
                                                    <small id="fullname_pelapor_error" class="form-text text-muted err-form"></small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6 form-group">
                                                    <label for="tempat_lahir_pelapor">Tempat Lahir</label>
                                                    <input type="text" name="tempat_lahir_pelapor" id="tempat_lahir_pelapor" class="form-control" placeholder="Tempat Lahir" onkeyup="lettersOnly(this)">
                                                    <small id="tempat_lahir_pelapor_error" class="form-text text-muted err-form"></small>
                                                </div>
                                                <div class="col-lg-6 form-group">
                                                    <label for="tanggal_lahir_pelapor">Tanggal Lahir</label>
                                                    <input type="date" name="tanggal_lahir_pelapor" id="tanggal_lahir_pelapor" class="form-control">
                                                    <small id="tanggal_lahir_pelapor_error" class="form-text text-muted err-form"></small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6 form-group">
                                                    <label for="kewarganegaraan">Kewarganegaraan</label>
                                                    <select name="kewarganegaraan" id="kewarganegaraan" class="custom-select">
                                                        <option disabled selected>Kewarganegaraan</option>
                                                        <option value="WNI">WNI</option>
                                                        <option value="WNA">WNA</option>
                                                    </select>
                                                    <small id="kewarganegaraan_error" class="form-text text-muted err-form"></small>
                                                </div>
                                                <div class="col-lg-6 form-group">
                                                    <label for="jenis_kelamin_pelapor">Jenis Kelamin</label>
                                                    <select class="custom-select" name="jenis_kelamin_pelapor" id="jenis_kelamin_pelapor">
                                                        <option disabled selected>Jenis Kelamin</option>
                                                        <option value="1">Laki Laki</option>
                                                        <option value="2">Perempuan</option>
                                                    </select>
                                                    <small id="jenis_kelamin_pelapor_error" class="form-text text-muted err-form"></small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6 form-group">
                                                    <label for="pekerjaan">Pekerjaan</label>
                                                    <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" placeholder="Pekerjaan" onkeyup="lettersOnly(this)">
                                                    <small id="pekerjaan_error" class="form-text text-muted err-form"></small>
                                                </div>
                                                <div class="col-lg-6 form-group">
                                                    <label for="image">Gambar</label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input image" id="image" name="image">
                                                        <label class="custom-file-label image-label" for="image">Choose file</label>
                                                    </div>
                                                    <small id="image_error" class="form-text text-muted err-form"></small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6 form-group">
                                                    <label for="alamat_pelapor">Alamat</label>
                                                    <input type="text" name="alamat_pelapor" id="alamat_pelapor" class="form-control" placeholder="Alamat">
                                                    <small id="alamat_pelapor_error" class="form-text text-muted err-form"></small>
                                                </div>
                                                <div class="col-lg-6 form-group">
                                                    <label for="telp">Nomor Telepon</label>
                                                    <input type="number" name="telp" id="telp" class="form-control" placeholder="Nomor Telepon">
                                                    <small id="telp_error" class="form-text text-muted err-form"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset id="personal-field">
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-7">
                                                <h2 class="fs-title">Data BPKB / STNK</h2>
                                            </div>
                                            <div class="col-5">
                                                <h2 class="steps">Step 2 - 3</h2>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 form-group">
                                                <label for="nomor_polisi">Nomor Polisi</label>
                                                <input type="text" name="nomor_polisi" id="nomor_polisi" class="form-control" placeholder="Nomor Polisi">
                                                <small id="nomor_polisi_error" class="form-text text-muted err-form"></small>
                                            </div>
                                            <div class="col-lg-6 form-group">
                                                <label for="tahun_kendaraan">Tahun Kendaraan</label>
                                                <input type="number" name="tahun_kendaraan" id="tahun_kendaraan" class="form-control" placeholder="Tahun Kendaraan">
                                                <small id="tahun_kendaraan_error" class="form-text text-muted err-form"></small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 form-group">
                                                <label for="nomor_rangka">Nomor Rangka</label>
                                                <input type="text" name="nomor_rangka" id="nomor_rangka" class="form-control" placeholder="Nomor Rangka">
                                                <small id="nomor_rangka_error" class="form-text text-muted err-form"></small>
                                            </div>
                                            <div class="col-lg-6 form-group">
                                                <label for="nomor_mesin">Nomor Mesin</label>
                                                <input type="text" name="nomor_mesin" id="nomor_mesin" class="form-control" placeholder="Nomor Mesin">
                                                <small id="nomor_mesin_error" class="form-text text-muted err-form"></small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 form-group">
                                                <label for="warna">Warna Kendaran</label>
                                                <input type="text" name="warna" id="warna" class="form-control" placeholder="Warna Kendaraan" onkeyup="lettersOnly(this)">
                                                <small id="warna_error" class="form-text text-muted err-form"></small>
                                            </div>
                                            <div class="col-lg-6 form-group">
                                                <label for="merek">Merek Kendaran</label>
                                                <input type="text" name="merek" id="merek" class="form-control" placeholder="Merek Kendaraan" onkeyup="lettersOnly(this)">
                                                <small id="merek_error" class="form-text text-muted err-form"></small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 form-group">
                                                <label for="nama_stnk">Nama STNK</label>
                                                <input type="text" class="form-control" id="nama_stnk" name="nama_stnk" placeholder="Nama Di STNK" onkeyup="lettersOnly(this)"></input>
                                                <small id="nama_stnk_error" class="form-text text-muted err-form"></small>
                                            </div>
                                            <div class="col-lg-6 form-group">
                                                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                                                <select class="custom-select" name="jenis_kendaraan" id="jenis_kendaraan">
                                                    <option disabled selected>Jenis kendaraan</option>
                                                    <?php foreach ($jenis_kendaraan as $_jenis) : ?>
                                                        <option value="<?= $_jenis['id_jeniskendaraan']; ?>"><?= $_jenis['jenis_kendaraan']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <small id="jenis_kendaraan_error" class="form-text text-muted err-form"></small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 form-group">
                                                <label for="nomor_bpkb">Nomor BPKB</label>
                                                <input type="text" name="nomor_bpkb" id="nomor_bpkb" class="form-control" placeholder="Nomor BPKB">
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset id="payment-field" style="display:none;">
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-7">
                                                <h2 class="fs-title">Data TKP</h2>
                                            </div>
                                            <div class="col-5">
                                                <h2 class="steps">Step 3 - 3</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 form-group">
                                            <label for="tanggal_insiden">Tanggal Insiden</label>
                                            <input type="date" name="tanggal_insiden" id="tanggal_insiden" class="form-control">
                                            <small id="tanggal_insiden_error" class="form-text text-muted err-form"></small>
                                        </div>
                                        <div class="col-lg-6 form-group">
                                            <label for="jam_insiden">Jam Insiden</label>
                                            <input type="text" name="jam_insiden" id="jam_insiden" class="form-control" placeholder="Jam Kejadian">
                                            <small id="jam_insiden_error" class="form-text text-muted err-form"></small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 form-group">
                                            <label for="jenis_kasus">Jenis Kasus</label>
                                            <input type="text" name="jenis_kasus" id="jenis_kasus" class="form-control" placeholder="Jenis Kasus" onkeyup="lettersOnly(this)">
                                            <small id="jenis_kasus_error" class="form-text text-muted err-form"></small>
                                        </div>
                                        <div class="col-lg-6 form-group">
                                            <label for="tempat_insiden">Tempat Kejadian</label>
                                            <input type="text" name="tempat_insiden" id="tempat_insiden" class="form-control" placeholder="Tempat Insiden" onkeyup="lettersOnly(this)">
                                            <small id="tempat_insiden_error" class="form-text text-muted err-form"></small>
                                        </div>
                                    </div>
                                </fieldset>
                                <div>
                                    <input type="button" name="back" id="back" class="btnAction btnBack" style="display:none;" value="back">
                                    <input type="button" name="next" id="next" class="btnAction" value="next">
                                    <input type="submit" name="finish" id="finish" style="display:none;" class="btnAction" value="finish">
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cekData" tabindex="-1" role="dialog" aria-labelledby="cekDataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <form class="mt-4 mb-4">
                        <div class="form-group row">
                            <label for="nomor_identitas" class="col-sm-3 col-form-label">Nomor Identitas</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="nomor_identitas" placeholder="Nomor Identitas Pelapor" name="nomor_pelapor">
                                <small id="progress_nomor_pelapor" class="form-text text-muted err-form"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-9 offset-3">
                                <button type="submit" class="btn btn-primary" id="progress">Cek Data</button>
                            </div>
                        </div>
                    </form>
                    <div id="status_progress" style="display: none;">
                        <div class="card" style="border: 1px solid rgba(0, 0, 0, 0.125)">
                            <div class="card-header">
                                Status Progress
                            </div>
                            <div class="card-body p-4">
                                <div style="display: none;" id="status_satu" class="row">
                                    <div class="col-md-4">
                                        <p>Belum Di Proses</p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 5%;">0%</div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 mt-4">
                                                <div class="form-group">
                                                    <textarea class="form-control" rows="5">Silahkan Tunggu Kasus Sedang Di Validasi</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="display: none;" id="status_dua" class="row">
                                    <div class="col-md-4">
                                        <p>Sedang Di Proses</p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 35%;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100">35%</div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 mt-4">
                                                <div class="form-group">
                                                    <textarea class="form-control" rows="5">Silahkan Download Bukti Surat Dalam Bentuk PDF Bahwa Kasus Sedang Di Proses</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <a class="btn btn-primary download">Download</a>
                                    </div>
                                </div>
                                <div style="display: none;" id="status_tiga" class="row">
                                    <div class="col-md-4">
                                        <p>Sudah Di Proses</p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 70%;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100">70%</div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 mt-4">
                                                <div class="form-group">
                                                    <textarea class="form-control" rows="5">Silahkan Download Bukti Surat Dalam Bentuk PDF Bahwa Kasus Telah Di Proses</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <a class="btn btn-primary download">Download</a>
                                    </div>
                                </div>
                                <div style="display: none;" id="status_empat" class="row">
                                    <div class="col-md-4">
                                        <p>Selesai Di Proses</p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">100%</div>
                                        </div>
                                    </div>
                                    <div id="show_data_insiden" class="p-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>