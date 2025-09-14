
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <div class="row">
      <div class="col-md-12">
        <p class="text-center MT10" style="padding-top: 8px;">
          <img src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.png" />
        <h3 class="text-center" style="color: #fff;">Guwahati Municipal
          Corporation</h3>
      </div>
        </div>
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="background-color: #16dbcf; padding: 8px; border-radius: 4px; color: white;">Self-Assessment </div>
          <form name="payBillsDefault" method="post" action="GetBillDetailsForOnlinePayment">


            <div class="row">
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">OwnerName</label>
                              <input type="text" name="ownername" id="ownername" placeholder="Enter Your Name" class="form-control">
                          </div>
                          <div class="form-group col-lg-5 col-sm-12">
                            <label class=" form-control-label" name="guardlabel" id="label1">Father's/Husband's/Guardian Name</label>
                            <select class="col-sm-3 ms-4" name="generalFlag">
                              <option >SELECT</option>
                              <option value="FATHER">FATHER</option>
                              <option value="HUSBAND">HUSBAND</option>
                              <option value="GUARDIAN">GUARDIAN</option>
                            </select>
                            <input type="text" name="guardname" id="guardname" placeholder="Enter Your Guardian Name" class="col-lg-12 form-control">
                          </div>
                          <div class="form-group col-lg-3 col-sm-2">
                            <label class=" form-control-label" id="label1">Gender</label>
                            <select  name="gender"  class=" form-control col-sm-12 ms-4" >
                              <option >SELECT</option>
                              <option value="MALE">MALE</option>
                              <option value="FEMALE">FEMALE</option>
                              <option value="OTHERS">OTHERS</option>
                              </select>
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Dath of Birth</label>
                              <input type="date" name="dob" id="dob" placeholder="" class="form-control">
                          </div>
            </div>
            <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h3 class="card-title">Propery details</h3>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Zone :</label>
                                <select  name="zone" id="zone" class=" form-control col-sm-12 ms-4" >
                                  <option value="" >SELECT</option>
                                  <?php 
                                    foreach($zone as $row)
                                    { 
                                      echo '<option value="'. $row->ZoneId.'">'. $row->Name.'</option>';
                                    }
                                    ?> 
                                </select>
                              </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">WardNo :</label>
                                <select  name="wardno" id="wardno" class=" form-control col-sm-12 ms-4" >
                                  <option >SELECT</option>
                                </select>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">RoadNo :</label>
                                <select  name="roadno" id="roadno" class=" form-control col-sm-12 ms-4" >
                                  <option >SELECT</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">RoadName</label>
                              <input type="text" name="roadname" id="roadname" placeholder="Enter Your Road Name" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Lane</label>
                                <input type="text" name="lane" id="lane" placeholder="Enter Your Lane No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">By lane</label>
                                <input type="text" name="bylane" id="bylane" placeholder="Enter Your By lane No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Dag No</label>
                                <input type="text" name="dagno" id="dagno" placeholder="Enter Your Dag No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Patta No</label>
                                <input type="text" name="pattano" id="pattano" placeholder="Enter Your Patta No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Location</label>
                                <input type="text" name="location" id="location" placeholder="Enter Your Location" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">House No</label>
                              <input type="text" name="houseno" id="houseno" placeholder="Enter Your House No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Tax to be paid from (Year) :</label>
                                  <select  name="wef"  class=" form-control col-sm-12 ms-4" >
                                    <option >SELECT</option>

                                    <?php foreach ($wef_years as $year){ ?>
                                        <option value="<?php echo $year?>"><?php echo $year?></option>    
                                    <?php }?>
                                    
                                  </select>

                                 
                            </div>

                            <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Tax to be paid from (Qtr)</label>
                                 

                                  <select  name="wefQtr"  class=" form-control col-sm-2 ms-4" >
                                   <option value='1'>1
                                   <option value='2'>2
                                   <option value='3'>3
                                   <option value='4'>4
                                    
                                  </select>
                            </div>
            </div>
            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h3 class="card-title">Construction details</h3>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Year of Construction</label>
                                <input type="text" name="yearofconstruction" id="yearofconstruction" placeholder="Enter Measurement" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Date Of Assesment</label>
                                  <input type="date" name="dateofassesment" id="dateofassesment" placeholder="Enter Apdcl-No" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Land Type :</label>
                                  <select  name="landtype" id="landtype"  class=" form-control col-sm-12 ms-4" >
                                    <option >SELECT</option>
                                   
                                  </select>
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Building Type :</label>
                                  <select  name="buildingtype" id="buildingtype"  class=" form-control col-sm-12 ms-4" >
                                    <option >SELECT</option>
                                   
                                  </select>
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Building Usage :</label>
                                  <select  name="buildingusage" id="buildingusage"  class=" form-control col-sm-12 ms-4" >
                                    <option >SELECT</option>
                                   
                                  </select>
                              </div>
            </div>
            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h3 class="card-title">Tax details </h3>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Grossarv</label>
                                <input type="text" name="Grossarv" id="Grossarv" placeholder="Enter Gross Arv" class="form-control" 
                                value="<?=$asmt_cal['totalannualratablevalue']?>">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">WaterTax is Applicable arv</label><br>
                                Yes  
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="Y" onclick=" fnCalcTaxDetails(this.value)" />
                                No 
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="N" onclick=" fnCalcTaxDetails(this.value)" checked="" />
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">General Tax (Qtrly)</label>
                                <input type="text" name="generaltax" id="generaltax" placeholder="Enter General Tax (Qtrly)" class="form-control">
                              </div>
                              
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Light Tax (Qtrly)</label>
                                <input type="text" name="lighttax" id="lighttax" placeholder="Enter Light Tax (Qtrly)" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Water Tax (Qtrly)</label>
                                <input type="text" name="watertax" id="watertax" placeholder="Enter Water Tax (Qtrly)" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Scavanging Tax (Qtrly)</label>
                                <input type="text" name="scavangingtax" id="scavangingtax" placeholder="Enter Scavanging Tax (Qtrly)" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">UrbanTax (Annually)</label>
                                <input type="text" name="urbantax" id="urbantax" placeholder="Enter UrbanTax (Annually)" class="form-control">
                              </div>
            </div>
            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h3 class="card-title">Contact details</h3>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Email ID 1:</label>
                                <input type="text" name="EmailID1" id="EmailID1" placeholder="Enter Your EmailID 1" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" id="label1">Email ID 2:</label>
                                <input type="text" name="EmailID2" id="EmailID2" placeholder="Enter Your EmailID 2" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Land Line No.</label>
                                  <input type="text" name="landlineno" id="landlineno" placeholder="Enter Your Land Line No" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Mobile No.</label>
                                  <input type="text" name="mobilenumber" id="mobilenumber" placeholder="Enter Your Mobile No" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Present Staying Address</label>
                                  <input type="text" name="presentaddress" id="presentaddress" placeholder="Enter Your Present Staying Address" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Permanent Address</label>
                                  <input type="text" name="permanentaddress" id="permanentaddress" placeholder="Enter Your Permanent Address" class="form-control">
                                </div>
                                <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">Location</label>
                                  <input type="text" name="location" id="location" placeholder="Enter Your Location" class="form-control">
                                </div>
                                <div class="form-group col-lg-4">
                                  <label class=" form-control-label" id="label1">House No</label>
                                  <input type="text" name="HouseNo" id="HouseNo" placeholder="Enter Your House No" class="form-control">
                                </div>

                                <input type="hidden" name="g_zone_hid" id="g_zone_hid">
            </div>


            <div class="row">
                        <div class="col-lg-12 ">
                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Details">
                        </div>
            </div>
                        
          </form>
      </div>
  </div>
</div>
</div>

                              
<?php include 'footer.php' ?>


<script>
  $(document).ready(function(){

      loadBuildingType();
      loadBuildingUsage();
      loadLandType();

      //fnCalcTaxDetails();



     

    
  })


    function loadLandType(){



    $.ajax({
      url:"<?php echo base_url(); ?>AssessementController/fetch_land_type",
      method: "GET",
      success: function(data)
      {
        console.log(data);
        $("#landtype").html(data);
       // $('#buildingtype').html('<option value="" >SELECT</option>')
      }
    })

  }

  function loadBuildingType(){



    $.ajax({
      url:"<?php echo base_url(); ?>AssessementController/fetch_build_type",
      method: "GET",
      success: function(data)
      {
        console.log(data);
        $("#buildingtype").html(data);
       // $('#buildingtype').html('<option value="" >SELECT</option>')
      }
    })

  }


  function loadBuildingUsage(){



    $.ajax({
      url:"<?php echo base_url(); ?>AssessementController/fetch_build_usage",
      method: "GET",
      success: function(data)
      {
        console.log(data);
        $("#buildingusage").html(data);
       // $('#buildingtype').html('<option value="" >SELECT</option>')
      }
    })

  }


  $('#zone').change(function(){
    var zone_id =$('#zone').val();

    var zone_name =$( "#zone option:selected" ).text();
    $('#g_zone_hid').val(zone_name);

    // alert(zone_id);exit;
    if (zone_id != '')
    {
      $.ajax({
        url:"<?php echo base_url(); ?>AssessementController/fetch_ward",
        method: "POST",
        data:{zone_id:zone_id},
        success: function(data)
        {
          console.log(data);
          $("#wardno").html(data);
          $('#roadno').html('<option value="" >SELECT</option>')
        }
      })
    }
  })
  
  $('#wardno').change(function(){
    var zone_name =$( "#zone option:selected" ).text();
    var ward_name =$( "#wardno option:selected" ).text();
    // alert(ward_name);
    if (ward_name != '')
    {
      $.ajax({
        url:"<?php echo base_url(); ?>AssessementController/fetch_road",
        method: "POST",
        data:{zone:zone_name,ward:ward_name},
        success: function(data)
        {
          console.log(data);
          $("#roadno").html(data);
          // $('#roadno').html('<option value="" >SELECT</option>')
        }
      })
    }
  })

  function fnCalcTaxDetails(x)
      {

        
          
         // var buildUsage=document.AssessmentCreation.buildingUsage.options[document.AssessmentCreation.buildingUsage.selectedIndex].value;
          var buildUsage=$( "#buildingusage option:selected" ).text();
          //var arv= document.AssessmentCreation.grossArv.value;
          var arv= $( "#Grossarv").val();
          var waterPipe=x;

          console.log(buildUsage+arv+waterPipe);
          var sTax=eval(((arv)*(0.025))/4);
          var lTax=eval(((arv)*(0.01))/4);
          var uTax=eval(arv)*(0.03);
          var gTax='';
          var wTax='';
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
          if(waterPipe=='N')
          {
              wTax=eval(((arv)*0.075)/4);
          }
            

          $('#generaltax').val((Math.round(parseFloat(gTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#lighttax').val((Math.round(parseFloat(lTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#scavangingtax').val((Math.round(parseFloat(sTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#watertax').val((Math.round(parseFloat(wTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);
          $('#urbantax').val((Math.round(parseFloat(uTax))*Math.pow(10,2))/(Math.pow(10,2))+".00");//parseFloat(gTax);



         
      }


</script>



