
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<style>
  .error{
    color:red;
  }
</style>
<div class="container">
        <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Self-Assessment</h4></div>
           <form method="post"  action="<?php echo base_url('OldHoldingAssessmentController/assessment_record_final');?>" class="comment_form" id="AssessmentCreation" name="AssessmentCreation" enctype="multipart/form-data">

           <input type="hidden" name="buildUsage_hid" id="buildUsage_hid"  value="<?=$building_usage?>" readonly>
            
            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h4>Tax details </h4>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Gross Annual Rateable Value</label>
                                <input type="text" name="Grossarv" id="Grossarv" placeholder="Enter Gross Arv" class="form-control" 
                                value="<?=$asmt_cal['totalannualratablevalue']?>.00" readonly>
                              </div>
                              <input type="hidden" id="lasttwoyeararrear" name="lasttwoyeararrear" value="<?=$asmt_cal['lasttwoyeararrear']?>"> 
                              <input type="hidden" id="arrearupto201920" name="arrearupto201920" value="<?=$asmt_cal['get_annual_tax_upto_2022']?>"> 
                              <input type="hidden" id="coupon_id" name="coupon_id" value="<?=$asmt_cal['coupon_id']?>"> 
                              <input type="hidden" id="coupon_scheme" name="coupon_scheme" value="<?=$asmt_cal['coupon_scheme']?>"> 
                              <!-- <input type="hidden" id="dicount_amount" name="dicount_amount" value="<?=$asmt_cal['dicount_amount']?>">  -->
                              <input type="hidden" id="orginal_amount" name="orginal_amount" value="<?=$asmt_cal['arrear_upto_2009']?>"> 
                              <input type="hidden" id="total_arrear_amount" name="total_arrear_amount" value="<?=$asmt_cal['arrear_upto_2009']?>"> 
                              <!-- <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">WaterTax is Applicable arv</label><br>
                                Yes  
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="Y" onclick=" fnCalcTaxDetails(this.value)" />
                                No 
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="N" onclick=" fnCalcTaxDetails(this.value)" checked="" />
                              </div> -->
                              <input type="hidden" name="WaterTax" id="WaterTax" placeholder="" class="form-control" value="<?=$wtax?>" readonly>
                              <div class="form-group col-lg-4">
                                <!-- <label class=" form-control-label" id="label1">General Tax (Qtrly)</label> -->
                                <input type="hidden" name="generaltax" id="generaltax" placeholder="Enter General Tax (Qtrly)" class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                               <!--  <label class=" form-control-label" id="label1">Scavanging Tax (Qtrly)</label> -->
                                <input type="hidden" name="scavangingtax" id="scavangingtax" placeholder="Enter Scavanging Tax (Qtrly)" class="form-control" readonly>
                              </div>
                              
                              <div class="form-group col-lg-4">
                                <!-- <label class=" form-control-label" id="label1">Water Tax (Qtrly)</label> -->
                                <input type="hidden" name="watertax" id="watertax" placeholder="Enter Water Tax (Qtrly)" class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                               <!--  <label class=" form-control-label" id="label1">Light Tax (Qtrly)</label> -->
                                <input type="hidden" name="lighttax" id="lighttax" placeholder="Enter Light Tax (Qtrly)" class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <!-- <label class=" form-control-label" id="label1">UrbanTax (Annually)</label> -->
                                <input type="hidden" name="urbantax" id="urbantax" placeholder="Enter UrbanTax (Annually)" class="form-control" readonly>
                              </div>
                              
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Property Tax per Annum (For current Year)</label>
                                <input type="text" name="totalannualtax" id="totalannualtax" class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Property Tax per Quarter</label>
                                <input type="text" name="totalquarterlytax" id="totalquarterlytax" class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Year of Construction</label>
                                <input type="text" name="yearofconstruction" id="yearofconstruction" class="form-control" value="<?=$asmt_cal['yearofconstruction']?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">W.E.F</label>
                                <input type="text" name="wef" id="wef" class="form-control" value="<?=$asmt_cal['wef']?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                              </div>
                              
                             
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Arrear From <?=$asmt_cal['tax_paid_upto']?> to 2020<span id="amount" class="badge badge-pill badge-success" style="font-size: 15px;"></span></label>
                                <?php

                                    if($asmt_cal['arrear_upto_2009'] > 0)
                                    {
                                      $discounted_amount= $asmt_cal['arrear_upto_2009']-($asmt_cal['arrear_upto_2009']*$asmt_cal['dicount_amount'])/100;
                                      echo "<br><span class='badge badge-pill badge-success' style='font-size: 15px;'>".$asmt_cal['dicount_amount']."% OFF ".$asmt_cal['coupon_scheme']."</span>";
                                      

                                    }
                                ?>
                                <input type="hidden" id="dicount_amount" name="dicount_amount" value="<?=$discounted_amount?>"> 
                                <input type="text" name="arrear_201920" id="arrear_201920" class="form-control" value="<?=$discounted_amount?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Penalty upto 2019-20</label>
                                <input type="text" name="penalty201920" id="penalty201920" class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <!-- <label class=" form-control-label" id="label1">Arrear Upto 2019-20</span></label>
                                <input type="text" name="t_arrear_200920" id="t_arrear_200920" class="form-control" readonly> -->
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Arrear for Previous Year (2021 & 2022)</label>
                                <input type="text" name="previouspanalty" id="previouspanalty" class="form-control" value="<?=$asmt_cal['get_annual_tax_upto_2022']?>" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Penalty (for Arrear of 2021 & 2022)</label>
                                <input type="text" name="penalty" id="penalty" class="form-control" readonly>
                              </div>
                               <div class="form-group col-lg-4">
                              </div>
                             
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Amount to be Paid</label>
                                <input type="text" name="totalamount" id="totalamount" class="form-control" readonly>
                              </div>


                               
            </div>

            <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$asmt_cal['AssessmentKey']?>" class="form-control" readonly>
            <br>
            


            <div class="row">
                        <div class="col-lg-12 ">
                        <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                        </div>
            </div>
                        
          </form>
      </div>
  </div>
</div>
</div>

                              
<?php include viewPath('footer'); ?>


<script>
  $(document).ready(function(){

    var waterTax =$('#WaterTax').val();
    console.log(waterTax);
    if (waterTax == 'N'){
      fnCalcTaxDetails('N');
    }
    if (waterTax == 'Y'){
      fnCalcTaxDetails('Y');
    }
    if (waterTax == 'O'){
      fnCalcTaxDetails('O');
    }
    
  })


  function fnCalcTaxDetails(x)
      {

          var buildUsage=$("#buildUsage_hid").val();;
         // var buildUsage="";
          //var arv= document.AssessmentCreation.grossArv.value;
          var arv= $( "#Grossarv").val();
          // console.log(arv);
          var waterPipe=x;

          console.log(buildUsage+arv+waterPipe);
          var sTax=eval(((arv)*(0.025))/4);
          var lTax=eval(((arv)*(0.01))/4);
          var uTax=eval(arv)*(0.03);
          var gTax='';
          var wTax='';
          var previouspanalty=$('#previouspanalty').val();
          var arrear_201920=$('#arrear_201920').val();
          // var arrear_201920=0;
          
          // console.log(lastTwoYeararrear);
          if(buildUsage=="Residential")
          {
              gTax=eval(((arv)*0.1)/4);
          }
          else
          {
              gTax=eval(((arv)*0.15)/4);
          }
          if(waterPipe=='Y')
          {
              wTax=eval(((arv)*0.1)/4);
          }
          if(waterPipe=='O')
          {
              wTax=eval(((arv)*0.075)/4);
          }
          if(waterPipe=='N')
          {
              wTax=0;
          }
          var annualTax =Math.round(parseFloat(gTax))+Math.round(parseFloat(lTax))+Math.round(parseFloat(sTax))+Math.round(parseFloat(wTax))
          var arrear_200809 = $('#arrear_200809').val();

          $('#generaltax').val((Math.round(parseFloat(gTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#lighttax').val((Math.round(parseFloat(lTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#scavangingtax').val((Math.round(parseFloat(sTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#watertax').val((Math.round(parseFloat(wTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#urbantax').val((Math.round(parseFloat(uTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#totalquarterlytax').val(annualTax+".00");
          $('#totalannualtax').val(annualTax*4+Math.round(parseFloat(uTax))+".00");
          

          $('#penalty').val(Math.round(previouspanalty*.1));
          $('#penalty201920').val(Math.round(arrear_201920*.1));

          // console.log(('#penalty').val());

           var penalty =$('#penalty').val();
           var panaltyTax201920 =$('#penalty201920').val();
           var previouspanalty =$('#previouspanalty').val();
           var arrear_201920 =$('#arrear_201920').val();

           var totalannualtax =  $('#totalannualtax').val();
     
           $('#totalamount').val(Math.round(parseFloat(totalannualtax))+Math.round(parseFloat(previouspanalty))+Math.round(parseFloat(panaltyTax201920))+Math.round(parseFloat(penalty))+Math.round(parseFloat(arrear_201920))); 
      }

</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

