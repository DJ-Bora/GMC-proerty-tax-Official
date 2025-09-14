
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Monthly Bill Generate</h4></div>
					<form name="payBillsDefault" method="post" action="<?php echo base_url('Monthly_bill_generate/get_assessment_details'); ?>">
                        <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">

                            <div class="form-group col-lg-12">
                                <label class=" form-control-label" >Select Zone : <span style="color: red;">*</span></label>
                                <select  name="zone" id="zone" class=" form-control col-sm-12 ms-4" >
                                  <option value="" selected disable>SELECT</option>
                                  <?php 
                                    foreach($zone as $row)
                                    { 
                                      echo '<option id="'. $row->ZoneId.'" value="'. $row->Name.'">'. $row->Name  .'</option>';
                                    }
                                    ?> 
                                </select>  
                                
                                <label class=" form-control-label" >Financial Year : <span style="color: red;">*</span></label>
                                <select  name="fin_yr" id="fin_yr" class=" form-control col-sm-12 ms-4" >
                                    <option selected disabled>SELECT</option>
                                    <option value="202324">2023-24</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12 MT20"style="padding-left: 29px;">
                            <input type="submit" value="&nbsp;Go &nbsp;" class="btn green" style="background-color: #2a75bb;">
                            <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>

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

