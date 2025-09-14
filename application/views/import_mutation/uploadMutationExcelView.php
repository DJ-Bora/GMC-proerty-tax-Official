<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewpath('header') ?>


<div class="container">
    <div class="row">
        <div class="col-md-12" style="padding: 12px; background-color: #ffffff;width: 100%; border-radius: 10px;">
            <div class="term-box" style="padding: 12px;background-color: #ffffff;">
                <h4>UPLOAD EXCEL FILE</h4>
                <form method="post" action="<?php echo base_url('Import_Mutation/uploadExcel'); ?>"  enctype="multipart/form-data">
                    <div class="form-group col-md-5" style="margin-top:30px;">
                        <label for="assmntExcel">Select File</label>
                        <input type="file" class="form-control" id="assmntExcel" name="assmntExcel" accept=".xlsx,.xls" required>
                        <br><button type="submit" class="btn btn-info btn-sm">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



</div>
<?php include viewpath('footer') ?>

<script src="<?php echo STYLE_URL;?>assets/plugins/toastr/toastr.min.js"></script>
<script>
  <?php if($this->session->flashdata('success')){ ?>
        toastr.success("<?php echo $this->session->flashdata('success'); ?>");
  <?php }else if($this->session->flashdata('error')){  ?>
      toastr.error("<?php echo $this->session->flashdata('error'); ?>");
  <?php }else if($this->session->flashdata('warning')){  ?>
      toastr.warning("<?php echo $this->session->flashdata('warning'); ?>");
  <?php }else if($this->session->flashdata('info')){  ?>
      toastr.info("<?php echo $this->session->flashdata('info'); ?>");
  <?php } ?>
</script>