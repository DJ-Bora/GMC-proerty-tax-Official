
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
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
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Self-Assessment</h4><hr></div>

            <form method="post" action="calculate" class="comment_form" id="AssessmentCreationCal" name="AssessmentCreationCal" enctype="multipart/form-data">


            <div class="row">
                <div class="col-lg-4 form-group">
                    <label for="">How many floors your building has?: <span style="color: red;">*</span></label>
                
                    <input class="col-lg-9" type="number" name="floors" id="floors" min=0>
                </div>
               
            </div>

            <div class="row floortablediv">
                <div class="col-lg-12 form-group">
                    <ul id="floors2"></ul>
                </div>
               
            </div>

            <div class="row">
                
                <div class="col-lg-4 form-group">
                    <label for="" required>Any vacant Land :</label>
               
                    <input type="radio" name="vacantland1" id="vacantland1" onclick="show3()"/> <label for="vacantland1">Yes</label>
                    <input type="radio"  name="vacantland2" id="vacantland2" onclick="show4()"/> <label for="vacantland2">No</label>
                </div>
                <div class="col-lg-4  inputdiv" id="vacantlandyes" style="display: none">
                    <label for="">Enter the measurement (sq m): <span style="color: red;">*</span></label>
                    <input class="col-lg-9" type="text" id="vacantland" name="vacantland" />
                </div>
            </div>

            <h3 >Land use For</h3>
            <hr>
            <div class="row">
                <div class="col-lg-4 form-group">
                    <h4 >Residential</h4>
                    <label for="">Enter Residential measurement (sq m):</label>
                    <input class="col-lg-9" type="text"  name="residential" id="residential">
                </div>
                <div class="col-lg-4 form-group">
                    <h4>Rented Residential</h4>
                    <label for="">Enter Rented Residential measurement (sq m):</label>
                    <input class="col-lg-9" type="text" name="rented_residential" id="rented_residential">
                </div>
                <div class="col-lg-4 form-group">
                    <h4>Commercial </h4>
                    <label for="">Enter Commercial measurement (sq m):</label>
                    <input class="col-lg-9" type="text"  name="commercial" id="commercial">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-lg-4 form-group">
                    <label for="" required>Is there a mezzanine floor :</label>
                    
                    <input type="radio" name="mezzanine" id="mezzanine1" onclick="show1()"/> <label for="">Yes</label>
                    <input type="radio"  name="mezzanine" id="mezzanine2" onclick="show2()"/> <label for="">No</label>
                </div>
                <div class="col-lg-4 form-group">
                     <div class="col-90 inputdiv" id="mezzanineyes" style="display: none">
                        <div class="col-9">
                            <label for="">Enter the Measurement (sq m):</label></div>
                            <input class="col-lg-9" type="text" name="mezzanine" id="mezzanine" />
                        </div>
                    </div>
                </div>           
                <div class="row">
                    <div class="col-lg-4 form-group">
                        <label for="" required>Is there parking in the building ?:</label>
                        <input type="radio" name="parking" id="parking1" onclick="ShowHideDiv()"/> <label>Yes</label>
                        <input type="radio"  name="parking" id="parking2" onclick="ShowHideDiv()"/> <label>No</label>
                    </div>
                    <div class="col-lg-4 form-group">
                        <div class="col-90 inputdiv" id="parkingyes" style="display: none">
                            <div class="col-"><label for="">Enter the Measurement (sq m):</label>
                            <input class="col-lg-9" type="text" id="parkingmeasure" name="parkingmeasure" /></div>
                            <div class="col-lg-5 form-group">
                                <label for="" required>Tiles ?:</label>
                                <input type="radio" name="tiles" id="tiles1" /> <label>Yes</label>
                                <input type="radio"  name="tiles" id="tiles2"/> <label>No</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-4 form-group">
                    <label class=" form-control-label" id="label1">WaterTax is Applicable arv ?:</label>
                                <label>Yes</label>
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="Y" onclick=" fnCalcTaxDetails(this.value)" />
                                <label>No</label> 
                                <input type="radio" class="" name="WaterTax" id="measurement"  value="N" onclick=" fnCalcTaxDetails(this.value)" />
                        </div>
                    </div>
                <div class="row">
                    <div class="col-lg-4 form-group">
                        <label for="" required>Year of Construction:</label>
                        
                        <input type="text" id="datepicker" disabled value="<?=$YearOfConstruction?>">
                    </div>
                </div>
                <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$AssessmentKey?>" class="form-control" readonly>
                <input type="hidden" name="Zone" id="Zone" value="<?=$Zone?>" class="form-control" readonly>
                <input type="hidden" name="Ward" id="Ward" value="<?=$Ward?>" class="form-control" readonly>
                <input type="hidden" name="RoadName" id="RoadName" value="<?=$RoadName?>" class="form-control" readonly>
                <input type="hidden" name="BuildingType" id="BuildingType" value="<?=$BuildingType?>" class="form-control" readonly>
                <input type="hidden" name="BuildingUsage" id="BuildingUsage" value="<?=$BuildingUsage?>" class="form-control" readonly>
                
                <br>     
                <div class="row">
                    <div class="col-lg-12">
                        <label for="">Upload Property docs (Image files like .jpg, .png are allowed):</label>
                        <hr>
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">Jama Bandi/ Namjari</label>
                        <input type="file" name="namjari" onchange="validateFile(this.files[0],'0')" id="upload_file_0">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">Sale Deed &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="saledeed" onchange="validateFile(this.files[0],'1')" id="upload_file_1">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">Building Permission</label>
                        <input type="file" name="buildingpermission" onchange="validateFile(this.files[0],'2')" id="upload_file_2">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">Machine Cost&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="machinecost" onchange="validateFile(this.files[0],'3')" id="upload_file_3">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">Builder Allotment/ Possession Letter</label>
                        <input type="file" name="builderallotment" onchange="validateFile(this.files[0],'4')" id="upload_file_4">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">ID Proof&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="idproof" onchange="validateFile(this.files[0],'5')" id="upload_file_5">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="">Building/ House Photo (font view)</label>
                        <input type="file" name="buildingphoto" onchange="validateFile(this.files[0],'6')" id="upload_file_6">
                    </div>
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
</div>

                              
<?php include 'footer.php' ?>

<!-- <script>
    $("#datepicker").datepicker({
        format: "yyyy",
        viewMode: "years", 
        minViewMode: "years"
    });
        
</script> -->

    <script type='text/javascript'>

    document.getElementById("floors").addEventListener("keyup", function()
    {
     // alert(this.value);
  
    var numberOfBoxes=parseInt(this.value);

    var boxesHTML="";

    console.log(numberOfBoxes);

   
      for (var i=0; numberOfBoxes >i; i++)
      {
         var boxesString="<div class='form-group  floordiv'> floor -"+i+" <br><label>Measurement (sq m):</label><input type='number'  name='Amount[]' id='parkingmeasure' class='col-sm-3 mt-1' min=0 /></label> <label>APDCL ConsumerID:</label><input type='number' min=0  name='ApdclId[]' id='apdclid' class='col-sm-3 mt-1' min=0 />  </div>";// <label> if tiles<input type='checkbox'  name='checktiles[]' style='width:40%' class='col-sm-3 mt-1' /> 
      
         boxesHTML+=boxesString;
        
      }
    document.getElementById('floors2').innerHTML=boxesHTML;

      });

      </script>



<script type="text/javascript">
  
    function show1(){
        document.getElementById('mezzanineyes').style.display ='block';
      }
      function show2(){
        document.getElementById('mezzanineyes').style.display = 'none';
      }
</script>
<script type="text/javascript">
    function ShowHideDiv() {
        var chkYes = document.getElementById("parking1");
        var dvPassport = document.getElementById("parkingyes").style.display = chkYes.checked ? "block" : "none";
        
    }
   
</script>

<script type="text/javascript">
    function show3(){
        document.getElementById('vacantlandyes').style.display ='block';
      }
      function show4(){
        document.getElementById('vacantlandyes').style.display = 'none';
      }
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script type="text/javascript">
    $(document).ready(function(){
    var BuildingUsage =$('#BuildingUsage').val();
    if(BuildingUsage == 686)
    {
        $("#rented_residential").prop('disabled', true);
        $("#commercial").prop('disabled', true);
        // alert(BuildingUsage);
    }
    if(BuildingUsage == 693)
    {
        $("#residential").prop('disabled', true);
        $("#commercial").prop('disabled', true);
        // alert(BuildingUsage);
    }
    if(BuildingUsage == 692)
    {
        $("#residential").prop('disabled', true);
        $("#rented_residential").prop('disabled', true);
        // alert(BuildingUsage);
    }
});

  $("#AssessmentCreationCal").validate({

    errorPlacement: function(label, element) {
            label.addClass('arrow');
            label.insertAfter(element);
        },
    wrapper: 'span',

    rules: {
      floors: {
        required: true
      },
      measurement: {
        required: true
      },
      ApdclId:  {
        required: true,
        minlength:10, 
        maxlength:10
      }
    }
  });
</script> 