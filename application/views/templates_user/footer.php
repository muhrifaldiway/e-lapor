</div> <!-- .site-wrap -->

<script src="<?= base_url('assets/user/'); ?>js/jquery-3.3.1.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery-migrate-3.0.1.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery-ui.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/popper.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/bootstrap.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/owl.carousel.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery.stellar.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery.countdown.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/bootstrap-datepicker.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery.easing.1.3.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/aos.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery.fancybox.min.js"></script>
<script src="<?= base_url('assets/user/'); ?>js/jquery.sticky.js"></script>


<script src="<?= base_url('assets/user/'); ?>js/main.js"></script>
<!-- <script src="<?= base_url('assets/user/'); ?>js/script.js"></script> -->

<script>
    function validate() {
        validasi = true;
        $(".err-form").html('');

        if ($("#account-field").css('display') != 'none') {
            if (!($("#nomor_pelapor").val())) {
                validasi = false;
                $("#nomor_pelapor_error").html("Nomor Identitas Kosong!");
            } else if ($("#nomor_pelapor").val().length < 12) {
                console.log('OK');
                validasi = false;
                $("#nomor_pelapor_error").html("Nomor Identitas Tidak Valid!");
            } else {
                let identitas_pelapor = $('#nomor_pelapor').val();
                console.log(identitas_pelapor)
                $.ajax({
                    url: "<?= base_url('home/coba') ?>",
                    method: 'POST',
                    data: {
                        identitas: identitas_pelapor
                    },
                    success: function(html) {
                        $('#nomor_pelapor_validation').html('');
                        $('#nomor_pelapor_error').html('');
                        if (html == "nomor identitas sudah terdaftar") {
                            validasi = false;
                            $('#nomor_pelapor_error').html(html);
                            $('#data_personal').hide();
                            $('#fullname_pelapor').val('');
                        } else if (html == "nomor identitas belum terdaftar") {
                            validasi = true;
                            $('#nomor_pelapor_validation').html(html);
                            $('#data_personal').show();
                        }
                    }
                });
            }

            if (!($("#fullname_pelapor").val())) {
                validasi = false;
                $("#fullname_pelapor_error").html("Nama Kosong!");
            }

            if (!($("#telp").val())) {
                validasi = false;
                $("#telp_error").html("Telepon Kosong!");
            }

            if (!($("#image").val())) {
                validasi = false;
                $("#image_error").html("Foto KTP/SIM Kosong!");
            }

            if (!($("#tempat_lahir_pelapor").val())) {
                validasi = false;
                $("#tempat_lahir_pelapor_error").html("Tempat Lahir Kosong!");
            }

            if (!($("#tanggal_lahir_pelapor").val())) {
                validasi = false;
                $("#tanggal_lahir_pelapor_error").html("Tanggal Lahir Kosong!");
            }

            if (!($("#kewarganegaraan").val())) {
                validasi = false;
                $("#kewarganegaraan_error").html("Kewarganegaraan Kosong!");
            }

            if (!($("#jenis_kelamin_pelapor").val())) {
                validasi = false;
                $("#jenis_kelamin_pelapor_error").html("Jenis Kelamin Kosong!");
            }

            if (!($("#alamat_pelapor").val())) {
                validasi = false;
                $("#alamat_pelapor_error").html("Alamat Kosong!");
            }

            if (!($("#pekerjaan").val())) {
                validasi = false;
                $("#pekerjaan_error").html("Pekerjaan Kosong!");
            }

        }

        if ($("#personal-field").css('display') != 'none') {
            if (!($("#nomor_polisi").val())) {
                validasi = false;
                $("#nomor_polisi_error").html("Nomor polisi Kosong!");
            }

            if (!($("#tahun_kendaraan").val())) {
                validasi = false;
                $("#tahun_kendaraan_error").html("Tahun kendaraan Kosong!");
            }

            if (!($("#nomor_rangka").val())) {
                validasi = false;
                $("#nomor_rangka_error").html("Nomor rangka Kosong!");
            }

            if (!($("#nomor_mesin").val())) {
                validasi = false;
                $("#nomor_mesin_error").html("Nomor mesin Kosong!");
            }

            if (!($("#warna").val())) {
                validasi = false;
                $("#warna_error").html("Warna kendaraan Kosong!");
            }

            if (!($("#merek").val())) {
                validasi = false;
                $("#merek_error").html("Merek kendaraan Kosong!");
            }

            if (!($("#nama_stnk").val())) {
                validasi = false;
                $("#nama_stnk_error").html("Nama STNK Kosong!");
            }

            if (!($("#jenis_kendaraan").val())) {
                validasi = false;
                $("#jenis_kendaraan_error").html("Jenis Kendaraans Kosong!");
            }
        }

        if ($("#payment-field").css('display') != 'none') {
            if (!($("#tanggal_insiden").val())) {
                validasi = false;
                $("#tanggal_insiden_error").html("Tanggal kejadian Kosong!");
            }

            if (!($("#jam_insiden").val())) {
                validasi = false;
                $("#jam_insiden_error").html("Jam kejadian Kosong!");
            }

            if (!($("#tempat_insiden").val())) {
                validasi = false;
                $("#tempat_insiden_error").html("Hari kejadian Kosong!");
            }

            if (!($("#jenis_kasus").val())) {
                validasi = false;
                $("#jenis_kasus_error").html("Jenis kasus Kosong!");
            }
        }

        return validasi;

    }
    $(document).keypress(
        function(event) {
            if (event.which == '13') {
                event.preventDefault();
            }
        });

    $(document).ready(function() {
        $('.image').on('change', function() {
            let filename = $(this).val().split('\\').pop();
            $(this).next('.image-label').addClass("selected").html(filename);
        });

        let steps = $("fieldset").length;
        let step = 1;

        setProgressBar(step);

        $("#next").click(function() {
            let output = validate();
            console.log(output);
            if (output === true) {
                let current = $(".active");
                let next = $(".active").next("li");
                if (next.length > 0) {
                    $("#" + current.attr("id") + "-field").hide();
                    $("#" + next.attr("id") + "-field").show();
                    $("#back").show();
                    $("#finish").hide();
                    $(".active").removeClass("active");
                    next.addClass("active");
                    if ($(".active").attr("id") == $("li").last().attr("id")) {
                        $("#next").hide();
                        $("#finish").show();
                    }
                }
                setProgressBar(++step);
            }

        });

        $("#back").click(function() {
            let current = $(".active");
            let prev = $(".active").prev("li");
            if (prev.length > 0) {
                $("#" + current.attr("id") + "-field").hide();
                $("#" + prev.attr("id") + "-field").show();
                $("#next").show();
                $("#finish").hide();
                $(".active").removeClass("active");
                prev.addClass("active");
                if ($(".active").attr("id") == $("li").first().attr("id")) {
                    $("#back").hide();
                }
                setProgressBar(--step);
            }

        });

        $("input#finish").click(function(e) {
            let output = validate();
            let current = $(".active");

            if (output === true) {
                return true;
            } else {
                //prevent refresh
                e.preventDefault();
                $("#" + current.attr("id") + "-field").show();
                $("#back").show();
                $("#finish").show();
            }
        });

        $('#progress').click(function(e) {
            e.preventDefault();

            let identitas_pelapor = $('#nomor_identitas').val();

            if (identitas_pelapor == "") {
                $('#progress_nomor_pelapor').html("Nomor Identitas Kosong!");
            } else if (identitas_pelapor.length < 12) {
                $('#progress_nomor_pelapor').html("Nomor Identitas Tidak Valid!");
            } else {
                $.ajax({
                    url: "<?= base_url('home/coba') ?>",
                    method: 'POST',
                    data: {
                        identitas: identitas_pelapor
                    },
                    success: function(html) {
                        if (html == "nomor identitas sudah terdaftar") {
                            $('#progress_nomor_pelapor').html('');
                            $.ajax({
                                url: "<?= base_url('home/cekprogress') ?>",
                                method: 'POST',
                                data: {
                                    identitas: identitas_pelapor
                                },
                                success: function(progress) {
                                    $('#status_progress').show();
                                    if (progress == 0) {
                                        $('#status_satu').show();
                                        $('#status_dua').hide();
                                        $('#status_tiga').hide();
                                        $('#status_empat').hide();
                                        $('.download').attr('href', '');
                                        showData(progress, identitas_pelapor);
                                    } else if (progress == 1) {
                                        $('#status_dua').show();
                                        $('#status_satu').hide();
                                        $('#status_tiga').hide();
                                        $('#status_empat').hide();
                                        $('.download').attr('href', '<?= base_url('home/suratproses/') ?>' + identitas_pelapor);
                                        showData(progress, identitas_pelapor);
                                    } else if (progress == 2) {
                                        $('#status_tiga').show();
                                        $('#status_satu').hide();
                                        $('#status_dua').hide();
                                        $('#status_empat').hide();
                                        $('.download').attr('href', '<?= base_url('home/suratproses/') ?>' + identitas_pelapor);
                                        showData(progress, identitas_pelapor);
                                    } else if (progress == 3) {
                                        $('#status_empat').show();
                                        $('#status_satu').hide();
                                        $('#status_dua').hide();
                                        $('#status_tiga').hide();
                                        showData(progress, identitas_pelapor);
                                    }
                                }
                            });
                        } else if (html == "nomor identitas belum terdaftar") {
                            $('#progress_nomor_pelapor').html(html);
                            $('.download').attr('href', '');
                            $('#status_progress').hide();
                            $('#status_satu').hide();
                            $('#status_dua').hide();
                            $('#status_tiga').hide();
                            $('#status_empat').hide();
                        }
                    }
                });
            }
        });

        function setProgressBar(curStep) {
            let percent = parseFloat(100 / steps) * curStep;
            percent = percent.toFixed();
            $(".progress_regis")
                .css("width", percent + "%")
        }

        function showData(id, data) {
            if (id == 3) {
                if (window.XMLHttpRequest) {
                    // code for IE7+, Firefox, Chrome, Opera, Safari
                    xmlhttp = new XMLHttpRequest();
                } else {
                    // code for IE6, IE5
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("show_data_insiden").innerHTML = this.responseText;
                    }
                };
                xmlhttp.open("GET", "home/showdatainsiden/" + data, true);
                xmlhttp.send();
            } else {
                document.getElementById("show_data_insiden").innerHTML = "";
                return;
            }
        }

    });
</script>

</body>

</html>