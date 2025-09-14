
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<style>
    .error{
    color:red;
  }

  /* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

</style>


<div class="container">
    <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Update Your Property Details</h4><hr></div>
            <form method="post"  action="<?php echo base_url('Re_AssessmentController/assessment_record_step1');?>" class="comment_form" id="AssessmentCreation" name="AssessmentCreation" enctype="multipart/form-data">
                <div class="row">
                    <div class="form-group col-lg-4">
                        <label class=" form-control-label" >Land Type : <span style="color: red;">*</span></label>
                        <select  name="LandType" id="LandType"  class=" form-control col-sm-12 ms-4" >
                        <option >SELECT</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-4">
                        <label class=" form-control-label" >Building Type : <span style="color: red;">*</span></label>
                        <select  name="BuildingType" id="BuildingType"  class=" form-control col-sm-12 ms-4" >
                            <option selected disabled>SELECT</option>
                        
                        </select>
                    </div>
                    <div class="form-group col-lg-4">
                        <label class=" form-control-label" >Building Usage : <span style="color: red;">*</span></label>
                        <select  name="BuildingUsage" id="BuildingUsage"  class=" form-control col-sm-12 ms-4" >
                            <option selected disabled>SELECT</option>
                        
                        </select>
                    </div>
                </div>
                <input type="hidden" name="Old_AssessmentKey" id="Old_AssessmentKey" value="<?=$Old_AssessmentKey?>" class="form-control" readonly>
                <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$AssessmentKey?>" class="form-control" readonly>
                <input type="hidden" name="Zone" id="Zone" value="<?=$zone?>" class="form-control" readonly>
                <input type="hidden" name="Ward" id="Ward" value="<?=$wardnonew?>" class="form-control" readonly>
                <input type="hidden" name="RoadName" id="RoadName" value="<?=$roadname?>" class="form-control" readonly>
                <input type="hidden" name="yearofconstruction" id="yearofconstruction" value="<?=$yearofconstruction?>" class="form-control" readonly>
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-center">
                        <input type="submit" name="submit" class="btn btn-primary" value="Next >>" id="step1" >
                    </div>
                </div>
            </form>
            
            </div>
        </div>
    </div>
</div>

                              
<?php include viewPath('footer');?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script>
$(document).ready(function(){
    loadBuildingType();
    loadBuildingUsage();
    loadLandType();
})


function loadLandType(){

  $.ajax({
    url:"<?php echo base_url(); ?>Selfassesment/fetch_land_type",
    method: "GET",
    success: function(data)
    {
      // console.log(data);
      $("#LandType").html(data);
     // $('#buildingtype').html('<option value="" >SELECT</option>')
    }
  })
}

function loadBuildingType(){

  $.ajax({
    url:"<?php echo base_url(); ?>Selfassesment/fetch_build_type",
    method: "GET",
    success: function(data)
    {
      console.log(data);
      $("#BuildingType").html(data);
     // $('#buildingtype').html('<option value="" >SELECT</option>')
    }
  })

}


function loadBuildingUsage(){

  $.ajax({
    url:"<?php echo base_url(); ?>Selfassesment/fetch_build_usage",
    method: "GET",
    success: function(data)
    {
      // console.log(data);
      $("#BuildingUsage").html(data);
     // $('#buildingtype').html('<option value="" >SELECT</option>')
    }
  })

}
</script>