
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Search By Old Holding Number</h4></div>
					<form name="payBillsDefault" method="post" action="<?php echo base_url('Search_Holding_no/old_holding_search'); ?>">
                        <input type="hidden" name="bill_no"  class="form-control" onchange="isSpecialCharacter(this)" maxlength="15" >
                        <input type="hidden" name="typeapp">
                        <input type="hidden" name="type">
                        <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">
								<div class="form-group">
                                    <label>Enter Old Holding Number :</label>
                                    <input type="text" class="form-control"	name="old_holding_search" id="old_holding_search">
								</div>
						</div>
                        <div class="col-lg-12 MT20"style="padding-left: 29px;">
                            <input type="submit" value="&nbsp;Check &nbsp;"  onclick="fnGoToResultPage()" class="btn green" style="background-color: #2a75bb; color: white;">
                            <input type="button" value="Cancel" onclick="homepage()" class="btn btn-default">        
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>

<script src="<?php echo base_url();?>assets/plugins/toastr/toastr.min.js"></script>

<script type="text/javascript">
    function homepage(){
        window.location.href = "<?php echo base_url();?>";
    }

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
