
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <!-- <div class="row">
      <div class="col-md-12">
        <p class="text-center MT10" style="padding-top: 8px;">
          <img src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.png" />
        <h3 class="text-center" style="color: #fff;">Guwahati Municipal
          Corporation</h3>
      </div>
        </div> -->
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Assessment Details</h4></div>


            <form method="post"  action="#" class="comment_form" enctype="multipart/form-data">
            <div class="row">
                          <div class="form-group col-lg-12">
                              <label class=" form-control-label" ></label>
                          </div>
                        
            </div>

            <div class="row">
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >OwnerName </label>
                              <input type="text" name="ownername" id="ownername" value="<?=$OwnerName?>" class="form-control" readonly>
                          </div>

                           <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Assessment Key </label>
                              <input type="text" name="AssessmentKey" id="AssessmentKey" value="<?=$AssessmentKey?>" class="form-control" readonly>
                          </div>
                        
            </div>


            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h4>Tax details </h4>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Grossarv</label>
                                <input type="text" name="Grossarv" id="Grossarv" class="form-control" 
                                value="<?=$GrossArv?>" readonly>
                              </div>
                             
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">General Tax (Qtrly)</label>
                                <input type="text" name="generaltax" id="generaltax" class="form-control" value="<?=$GeneralTax?>" readonly>
                              </div>
                              
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Light Tax (Qtrly)</label>
                                <input type="text" name="lighttax" id="lighttax" class="form-control" value="<?=$LightTax?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Water Tax (Qtrly)</label>
                                <input type="text" name="watertax" id="watertax" class="form-control" value="<?=$WaterTax?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Scavanging Tax (Qtrly)</label>
                                <input type="text" name="scavangingtax" id="scavangingtax"  class="form-control" value="<?=$ScavengingTax?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">UrbanTax (Annually)</label>
                                <input type="text" name="urbantax" id="urbantax" class="form-control" value="<?=$UrbanTax?>" readonly>
                              </div>
            </div>

            <div class="row">
                         <!--  <div class="col-lg-12 ">
                          <input type="submit" name="submit" class="btn btn-primary" value="Approve">
                          </div> -->

                          <div class="form-group col-lg-2">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                

                                 <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal-objection">
                  Raise Objection
                </button>
                              </div>

                     
              </div>
            
            
            </form>


            <div class="modal fade" id="modal-objection">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h4 class="modal-title">Objection</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>

                  <form method="post" action="<?php echo base_url('Selfassesment/assessment_verify');?>" class="comment_form"  enctype="multipart/form-data">

                  <div class="modal-body">

                    
                    <div class="row">
                                  <div class="form-group col-lg-12">
                                      <label class=" form-control-label" id="label1">Mobile Number</label>
                                      <input type="number" name="mob_no" id="mob_no" placeholder="Enter Your Mobile Number" class="form-control">

                                      <a href="javascript:;" class="btn btn-info btn-sm" onclick="sendOTP()">
                                                      Get Otp &nbsp;<i class="fas fa-gear text-info"></i>
                                                    </a>
                                  </div>
                                 
                    </div>

                      <div class="row">
                                  <div class="form-group col-lg-12">
                                      <label class=" form-control-label">OTP</label>
                                      <input type="text" name="mob_otp" id="mob_otp" placeholder="Enter OTP" class="form-control">

                                      <a href="javascript:;" class="btn btn-default btn-sm" onclick="verifyOTP()" >
                                        Verify &nbsp;<i class="fas fa-check text-info"></i>
                                      </a>
                                  </div>
                                 
                    </div>

                    <div class="row">
                                  <div class="form-group col-lg-12">
                                      <label class=" form-control-label">Your Comments</label>
                                      
                                      <textarea name="c_remarks" id="c_remarks">
                                        
                                      </textarea>
                                  </div>
                                 
                    </div>

                 
                    

                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="obj_btn" value="obj_btn" disabled="true">Submit</button>

                  </div>


                  </form>
                </div>
                <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
            </div>



          
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>


<script type="text/javascript">
  
  function sendOTP(){
    var mob_no=$("#appl_mob").val();
    alert("OTP Sent to mobile number "+mob_no);
  }


  function verifyOTP(){

    var mob_otp=$("#mob_otp").val();

    if(mob_otp=='1111'){
      alert("Mobile verified successfully !");
      $("#obj_btn").prop('disabled', false);
    }
    else{
      alert("Wrong OTP !");
    }
    
  }

</script>

