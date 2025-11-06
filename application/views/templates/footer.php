</div>
<!-- End of Main Content -->

<!-- Footer -->
<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Lulu Jesti <?= date('Y') ?></span>
        </div>
    </div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('assets/'); ?>vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('assets/'); ?>vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('assets/'); ?>js/sb-admin-2.min.js"></script>

<!-- Page level plugins -->
<script src="<?= base_url('assets/'); ?>vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script>
    function validasi() {
        var output = true;
        $(".invalid-feedback").html('');

        if ($("#form_selesai").css('display') != 'none') {
            if (!($("#image").val())) {
                output = false;
                $("#image_error").html("Foto bukti selesai required!");
                $("#image_error").show();
            } else {
                $("#image_error").hide();
            }

            if (!($("#keterangan").val())) {
                output = false;
                $("#keterangan_error").html("Keterangan required!");
                $("#keterangan_error").show();
            } else {
                $("#keterangan_error").hide();
            }
        }

        return output;
    }
    // Call the dataTables jQuery plugin
    $(document).ready(function() {
        $('#dataTable').DataTable();
        $('#dataTableDua').DataTable();
        let statusAwal = $('#status_detail').val();

        if (statusAwal == 3) {
            $('#form_selesai').show();
            $('#finish').hide();
            $('#file_input_custom').hide();
            $('#status_detail').attr('disabled', 'true');
            $('#keterangan').attr('readonly', 'true');
        }
    });

    $('.image').on('change', function() {
        let filename = $(this).val().split('\\').pop();
        $(this).next('.image-label').addClass("selected").html(filename);
    });

    $('#status_detail').change(function() {
        let status = $(this).val();
        console.log(status);

        if (status == 3) {
            $('#form_selesai').show();
        } else {
            $('#form_selesai').hide();
        }
    });

    $("input#finish").click(function(e) {
        var output = validasi();

        console.log(output);
        console.log($("#image").val());
        console.log($("#keterangan").val());
        console.log($('#image_error').html());

        if (output === true) {
            return true;
        } else {
            //prevent refresh
            e.preventDefault();
        }
    });

    $('.changed').on('change', function() {
        const menuId = $(this).data('menu');
        const roleId = $(this).data('role');

        $.ajax({
            url: "<?= base_url('admin/changeaccess'); ?>",
            type: 'POST',
            data: {
                menuId: menuId,
                roleId: roleId
            },
            success: function() {
                document.location.href = `<?= base_url('admin/roleaccess/') ?>${roleId}`
            }
        });
    });
</script>

</body>

</html>