<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>


<!-- <section class="content"> -->
<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; ">
                <h4>Search By Name</h4>
                </div>
        <div class="card-body card-block">
              <div class="col-md-4">
                  <div class="form-group">
                      <form method="post" action="<?php echo base_url('Csc/name_check');?>">
                          <label>Enter Your Name :</label>
                          <input type="text" class="form-control" name="name_search" id="name_search">
                          <span class="error" id="Name_msg"></span>
                          <br>
                          <input type="submit" value="&nbsp;Check &nbsp;" class="btn btn-primary">
                          <input type="button" value="Cancel" onclick="javascript:history.go(-1)"
                              class="btn btn-default">
                      </form>
                  </div>
              </div>
        </div>
      </div>
    </div>
</div>
<!-- </section> -->

<?php include 'footer.php' ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/toastr/toastr.min.js"></script>

<script type="text/javascript">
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