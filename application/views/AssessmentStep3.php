<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Assessment Tax Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">New Assessment</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<section class="content">
<div class="row">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Tax Details</h3>
        </div>
        <div class="card-body card-block">
        <form method="post"  action="<?php echo base_url('AssessementController/assessment_record_final');?>" class="comment_form" id="AssessmentCreation" name="AssessmentCreation" enctype="multipart/form-data">

            <input type="hidden" name="buildUsage_hid" id="buildUsage_hid"  value="<?=$building_usage?>" readonly>
            
            <div class="row">
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Grossarv</label>
                                <input type="text" name="Grossarv" id="Grossarv" placeholder="Enter Gross Arv" class="form-control" 
                                value="<?=$asmt_cal['totalannualratablevalue']?>.00" readonly>
                            </div>
                            <input type="hidden" id="penaltyyear" name="penaltyyear" value="<?=$asmt_cal['penaltyyear']?>">
                            <!-- <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">WaterTax is Applicable arv</label><br>
                                Yes  
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="Y" onclick=" fnCalcTaxDetails(this.value)" />
                                No 
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="N" onclick=" fnCalcTaxDetails(this.value)" checked="" />
                            </div> -->
                            <input type="hidden" name="WaterTax" id="WaterTax" placeholder="" class="form-control" value="<?=$wtax?>" readonly>
                            <div class="form-group col-lg-4">
                               <!--  <label class=" form-control-label" id="label1">General Tax (Qtrly)</label> -->
                                <input type="hidden" name="generaltax" id="generaltax" placeholder="Enter General Tax (Qtrly)" class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                              <!--   <label class=" form-control-label" id="label1">Scavanging Tax (Qtrly)</label> -->
                                <input type="hidden" name="scavangingtax" id="scavangingtax" placeholder="Enter Scavanging Tax (Qtrly)" class="form-control" readonly>
                            </div>
                            
                            <div class="form-group col-lg-4">
                               <!--  <label class=" form-control-label" id="label1">Water Tax (Qtrly)</label> -->
                                <input type="hidden" name="watertax" id="watertax" placeholder="Enter Water Tax (Qtrly)" class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                                <!-- <label class=" form-control-label" id="label1">Light Tax (Qtrly)</label> -->
                                <input type="hidden" name="lighttax" id="lighttax" placeholder="Enter Light Tax (Qtrly)" class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                               <!--  <label class=" form-control-label" id="label1">UrbanTax (Annually)</label> -->
                                <input type="hidden" name="urbantax" id="urbantax" placeholder="Enter UrbanTax (Annually)" class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Property Tax per Annum</label>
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
                            </div>
                            <div class="form-group col-lg-4">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Arrear for Previous Year</label>
                                <input type="text" name="previouspanalty" id="previouspanalty" class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Penalty</label>
                                <input type="text" name="penalty" id="penalty" class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Total Amount Should be Paid</label>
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
</section>

<?php include 'includes/footer.php' ?>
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
          var panaltyTax= $("#penaltyyear").val()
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

          $('#generaltax').val((Math.round(parseFloat(gTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#lighttax').val((Math.round(parseFloat(lTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#scavangingtax').val((Math.round(parseFloat(sTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#watertax').val((Math.round(parseFloat(wTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#urbantax').val((Math.round(parseFloat(uTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#totalquarterlytax').val(annualTax+".00");
          $('#totalannualtax').val(annualTax*4+".00");
          $('#previouspanalty').val((annualTax)*4*panaltyTax+".00");
          $('#penalty').val(Math.round(((annualTax)*4*panaltyTax)*.1)+".00");
          $('#totalamount').val((annualTax*4)+((annualTax)*4*panaltyTax)+(Math.round(((annualTax)*4*panaltyTax)*.1))+(Math.round(parseFloat(uTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");

         
      }

</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

