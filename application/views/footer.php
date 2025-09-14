<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<footer class="footer-txt text-center col-md-12" style="background-color: #ffffff17; padding-top: 20px; margin-top: 10px;">
        <p class="text-center"  style="color: white;"><a href="<?php echo base_url('Selfassesment/pp');?>"  style="color: white;">Privacy
                Policy</a> | <a
                href="<?php echo base_url('Selfassesment/cp');?>" style="color: white;">Refund/Cancellation
                Policy</a> | <a href="<?php echo base_url('Selfassesment/lp');?>" style="color: white;">List
                of Products and Services</a>
        </p>
        <!-- <p class="text-center" style="font-size: 11px;color: white;">
            Design and Developed By <a href="#" style="font-size: 11px;color: black;">TapApp Infotech & Consultancy</a>
        </p> -->
</footer>


<!-- jQuery -->
<script src="<?php echo STYLE_URL;?>assets/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo STYLE_URL;?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo STYLE_URL;?>assets/js/adminlte.min.js"></script>

<script src="<?php echo STYLE_URL;?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo STYLE_URL;?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo STYLE_URL;?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo STYLE_URL;?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<script src="<?php echo STYLE_URL;?>assets/plugins/toastr/toastr.min.js"></script>

<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });

    

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });

    $.validator.setDefaults({
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
      },
      highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });

  });
  
  
</script>

</body>
</html>
