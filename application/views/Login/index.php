<div class="site-blocks-cover overlay" style="background-image: url(<?= base_url('assets/user/'); ?>img/ditlantas.jpeg);" data-aos="fade" id="home-section">

    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-8 text-center text-uppercase">
                <h1 class="letter-2">Ditlantas Polda Sulteng</h1>
                <p>Kepolisian Daerah Sulawesi Tengah</p>
                <a href="<?php base_url('auth2'); ?>login/auth2" class="btn btn-primary">LOGIN</a>
                <a href="<?php base_url('login/daftar'); ?>login/daftar" class="btn btn-danger">DAFTAR</a>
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


</div>
</div>