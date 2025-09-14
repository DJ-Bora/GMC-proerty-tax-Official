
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
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Re-Assessment</h4><hr></div>

            <form method="post" action="calculate" class="comment_form" id="AssessmentCreationCal" name="AssessmentCreationCal" enctype="multipart/form-data">


            <div class="row">
                <div class="col-lg-4 form-group " id="buildingtype">
                   
                </div>
                   
            </div>
            <div class="row">
                <div class="col-lg-4 form-group">
                    <div class="col-12 inputdiv" id="rcctypeyes" style="display: none">
                        <div class="col-"><label for="">How many Flat/ Apartment in the Building<span style="color: red;">*</span> </label>
                        <input class="col-lg-9" type="text" id="howmanyflat" name="howmanyflat" /></div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 form-group">
                    <label for="">Area of Land (Sq. f): <span style="color: red;">*</span> 
                        <i class="fas fa-info-circle text-primary" data-toggle="tooltip" data-placement="right" 
                            title="CONVERSION:&#010;&#010;1 Lessa = 144 Sq.f&#010;1 Sq. m = 10.76 Sq.f"></i>
                    </label>
                
                    <input class="col-lg-9" type="number" name="areaofland" id="areaofland" min=0>
                </div>
               
            </div>
            <div class="row">
                <div class="col-lg-4 form-group" id="floor_div">
                    <label for="">How many floors your building has? : <span style="color: red;">*</span></label>
                
                    <input class="col-lg-9" type="number" name="floors" id="floors" min=0 disabled="true" onkeyup="clearVLV();">
                </div>
                <div class="col-lg-12 form-group" style="display: none;" id="athouse_div">
                    <label for="">House Cover Land(sq f) : <span style="color: red;">*</span></label>
                    <input type='number'  name='Amount[]' id='housecoverland' value=0 class='col-sm-3 mt-1' min=0 onkeyup='calVacantLand(this.value)'/>
                    <label>APDCL ConsumerID:</label>
                    <input type='text' min=0  name='ApdclId' id='apdclid' class='col-sm-3 mt-1' min=0 />
                </div>
               
            </div>

            <div class="row floortablediv">
                <div class="col-lg-12 form-group">
                    <ul id="flat"></ul>
                    <ul id="hcl"></ul>
                    <ul id="apdclFlat"></ul>
                    <ul id="floors2"></ul>
                </div>
            </div>


            <div class="row">
                
                <div class="col-lg-4 form-group">
                    <label for="" required>Vacant Land (sq. f):</label>
                    <input class="col-lg-9" type="text" id="vacantland" name="vacantland" readonly/>
                </div>
            </div>

            <h3 >Land use For</h3>
            <hr>
            <div class="row">
                <div class="col-lg-4 form-group" id="resi_div">
                    <h4 >Residential</h4>
                    <label for="">Enter Residential measurement (sq. f): <span style="color: red;">*</span></label>
                    <input class="col-lg-9" type="text"  name="residential" id="residential" onkeyup='valuecheck(this.value)'>
                </div>
                <div class="col-lg-4 form-group" id="rented_div">
                    <h4>Rented Residential</h4>
                    <label for="">Enter Rented Residential measurement (sq. f): <span style="color: red;">*</span></label>
                    <input class="col-lg-9" type="text" name="rented_residential" id="rented_residential">
                </div>
                <div class="col-lg-4 form-group" id="comm_div">
                    <h4>Commercial </h4>
                    <label for="">Enter Commercial measurement (sq. f): <span style="color: red;">*</span></label>
                    <input class="col-lg-9" type="text"  name="commercial" id="commercial">
                </div>
            </div>
            <br>
            <div class="row" id="mezz_div">
                <div class="col-lg-4 form-group" >
                    <label for="" required>Is there a mezzanine floor :</label>
                    <input type="radio" name="mezzanine" id="mezzanine1" onclick="show1()"/> <label for="">Yes</label>
                    <input type="radio"  name="mezzanine" id="mezzanine2" onclick="show2()" checked/> <label for="">No</label>
                </div>
                <div class="col-lg-4 form-group">
                     <div class="col-90 inputdiv" id="mezzanineyes" style="display: none">
                        <div class="col-9">
                            <label for="">Enter the Measurement (sq. f):</label>
                            <input class="col-lg-9" type="text" name="mezzanine" id="mezzanine" />
                        </div>
                    </div>
                </div>   
            </div>        
            <div class="row" id="park_div">
                <div class="col-lg-4 form-group" >
                    <label for="" required>Is there parking in the building ?:</label>
                    <input type="radio" name="parking" id="parking1" onclick="ShowHideDiv()"/> <label>Yes</label>
                    <input type="radio"  name="parking" id="parking2" onclick="ShowHideDiv()" checked/> <label>No</label>
                </div>
                <div class="col-lg-4 form-group">
                    <div class="col-90 inputdiv" id="parkingyes" style="display: none">
                        <div class="col-"><label for="">Enter the Measurement (sq. f):</label>
                        <input class="col-lg-9" type="text" id="parkingmeasure" name="parkingmeasure" /></div>

                    </div>
                </div>
            </div>
            <div class="row" id="imag_div">
                <div class="col-lg-4 form-group">
                    <label for="" required>Is there a Imaginary floor :</label>
                    <input type="radio" name="imaginary" id="imaginary1" value="Y" onclick="ShowHideDiv1(this.value)"/> <label>Yes</label>
                    <input type="radio"  name="imaginary" id="imaginary2" value="N" onclick="ShowHideDiv1(this.value)" checked/> <label>No</label>
                </div>
                <!-- <div class="col-lg-4 form-group">
                    <div class="col-90 inputdiv" id="imaginaryyes" style="display: none">
                        <div class="col-"><label for="">Enter the Measurement (sq. f):</label>
                        <input class="col-lg-9" type="text" id="imaginarymeasure" name="imaginarymeasure" /></div>

                    </div>
                </div> -->
            </div>
            <div class="row" id="machine_div">
                <div class="col-lg-5 form-group">
                    <label for="" required>Machine Cost (Lift Cost, Dg Cost, Central AC Cost) :</label>
                    <input type="radio" name="machinery" id="machinery1" onclick="ShowHideDiv2()"/> <label>Yes</label>
                    <input type="radio"  name="machinery" id="machinery2" onclick="ShowHideDiv2()" checked/> <label>No</label>
                </div>
                <div class="col-lg-4 form-group">
                    <div class="col-90 inputdiv" id="machineryyes" style="display: none">
                        <div class="col-"><label for="">Enter the Total Cost :</label>
                        <input class="col-lg-9" type="text" id="machinerymeasure" name="machinerymeasure" /></div>

                    </div>
                </div>
            </div>
                
            <div class="row">
            <div class="col-lg-12 form-group">
                <label class=" form-control-label" id="label1">Whether GMC water supply is available or not? :</label>
                    <label>&nbsp;Yes &nbsp;&nbsp;</label>
                    <input type="radio" class="" name="WaterTax" id="measurement"  value="Y" onclick=" fnCalcTaxDetails(this.value)" />
                    <label>&nbsp;Within 100 metres&nbsp;&nbsp;</label> 
                    <input type="radio" class="" name="WaterTax" id="measurement"  value="O" onclick=" fnCalcTaxDetails(this.value)" />
                    <label>&nbsp;No&nbsp;&nbsp;</label> 
                    <input type="radio" class="" name="WaterTax" id="measurement"  value="N" onclick=" fnCalcTaxDetails(this.value)" checked/>
                </div>
            </div>
                <div class="row">
                    <div class="col-lg-4 form-group">
                        <label for="" required>Year of Construction:</label>
                        
                        <input type="text" name="yearofconstruction" id="yearofconstruction" readonly value="<?=$yearofconstruction?>">
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="" required>W.E.F.:</label>
                        
                        <input type="text" name="wef" id="wef" readonly value="2023">
                    </div>
                </div>
                <input type="hidden" name="Old_AssessmentKey" id="Old_AssessmentKey" value="<?=$Old_AssessmentKey?>" class="form-control" readonly>
                <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$AssessmentKey?>" class="form-control" readonly>
                <input type="hidden" name="Zone" id="Zone" value="<?=$Zone?>" class="form-control" readonly>
                <input type="hidden" name="Ward" id="Ward" value="<?=$Ward?>" class="form-control" readonly>
                <input type="hidden" name="RoadName" id="RoadName" value="<?=$RoadName?>" class="form-control" readonly>
                <input type="hidden" name="LandType" id="LandType" value="<?=$LandType?>" class="form-control" readonly>
                <input type="hidden" name="BuildingType" id="BuildingType" value="<?=$BuildingType?>" class="form-control" readonly>
                <input type="hidden" name="BuildingUsage" id="BuildingUsage" value="<?=$BuildingUsage?>" class="form-control" readonly>
            
                <!-- <br>      -->
                <div class="row">
                    <div class="col-lg-12">
                        <label for="">Upload Property docs (Image files like .jpg, .png are allowed): </label>
                        <br><label for=""><span  style="color: red;">Note : All the file sizes should not exceed more than 1MB</span> </label>
                        <hr>
                    </div>
                    <div class="col-lg-4 form-group" id="namjari_div">
                        <label for="">Jama Bandi/ Namjari <span id="namjari_star" style="color: red;">*</span></label>
                        <input type="file" name="namjari" id="namjari" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_namjari"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="saledeed_div">
                        <label for="">Sale Deed <span id="saledeed_star" style="color: red;">*</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="saledeed" id="saledeed" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_saledeed"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="permission_div">
                        <label for="">Building Permission <span id="permission_star" style="color: red;">*</span></label>
                        <input type="file" name="buildingpermission"  id="buildingpermission" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_buildingpermission"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="machinecost_div">
                        <label for="">Machine Cost <span id="machine_star" style="color: red;">*</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="machinecost"  id="machinecost" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_machinecost"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="allotment_div">
                        <label for="">Builder Allotment/ Possession Letter <span id="allotment_star" style="color: red;">*</span></label>
                        <input type="file" name="builderallotment"  id="builderallotment" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_builderallotment"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="affidavit_div">
                        <label for="">Affidavit <span id="affidavit_star" style="color: red; display:none;">*</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="affidavit" id="affidavit" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_affidavit"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="idproof_div">
                        <label for="">ID Proof <span style="color: red;">*</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="file" name="idproof"  id="idproof" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_idproof"></span>
                    </div>
                    <div class="col-lg-4 form-group" id="housephoto_div">
                        <label for="">Building/ House Photo (front view) <span style="color: red;">*</span></label>
                        <input type="file" name="buildingphoto" id="buildingphoto" onchange="validateFile(this.files[0],this.id)"><br>
                        <span class="error" id="err_buildingphoto"></span>
                    </div>
              

                <div class="col-lg-12 row form-group">
                        &nbsp;&nbsp;&nbsp;<h5>
                            <input type="checkbox" value="tick" name="declaration" id="declaration" class="form-check-input" required /> 
                            <b>Declaration&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;
                        </b> 
                </div>

                <div class="col-lg-12 row form-group">
                                <h5>1) I hereby declare to abide by all the terms and conditions/rules and regulations.<br></h5>
                                
                                <h5>2) I understand that furnishing wrong information and false declaration will lead to cancellation of my Property Holding No.<br></h5>
                                <h5>3) It is certified that the given information are true to the best of my knowledge and belief.</h5>

                </div>

             </div>


                <div class="row">
                    <div class="col-lg-12 ">
                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Details">
                    </div>
                </div>
            </div>
          </form>
      </div>
      </div>
  </div>
</div>
</div>

                              
<?php include viewPath('footer');?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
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
        // $("#hcl").css('display','');
        var numberOfBoxes= this.value;
        
        var boxesHTML="";
        var boxesHTML2="";
        
        console.log(numberOfBoxes);
        
        if(numberOfBoxes == 0){
            console.log('nan');
            document.getElementById('floors2').innerHTML='Floor Count Cannot be Zero';
            document.getElementById('flat').innerHTML='Floor Count Cannot be Zero';
            document.getElementById('hcl').innerHTML='';
            document.getElementById('apdclFlat').innerHTML='';
        }

        
        if(numberOfBoxes == ''){
            console.log('nan');
            document.getElementById('floors2').innerHTML='Floor Count Cannot be Empty';
            document.getElementById('flat').innerHTML='Floor Count Cannot be Empty';
            document.getElementById('hcl').innerHTML='';
            document.getElementById('apdclFlat').innerHTML='';
        }
        
        if(numberOfBoxes > 0 ){
            var boxesString1="<div class='form-group  floordiv'> Ground Floor <br><label>House Cover Land(sq f):</label><input onkeyup='calVacantLand(this.value)' type='number'  name='Amount[]' id='hclmeasure' class='col-sm-3 mt-1' min=0 /></label> <label>APDCL ConsumerID:</label><input type='text' min=0  name='ApdclId[]' id='apdclid0' class='col-sm-3 mt-1' min=0 />  </div>";

            //Flat View
            document.getElementById('flat').innerHTML="<div class='form-group'><label>Please Specify Which Part/Floor you Would Like to Assess:</label>&nbsp;<input type='text'  name='flatpart' id='flatpart' class='col-sm-3 mt-1' /></div>";
    
            document.getElementById('hcl').innerHTML="<div class='form-group'><label>Building/house covered land (Based on Ground Floor):</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input onkeyup='calVacantLand(this.value)' type='number'  name='Amount[]' id='hclmeasure' class='col-sm-3 mt-1' min=0 /></div>";
            
            document.getElementById('apdclFlat').innerHTML="<div class='form-group'><label>APDCL ConsumerID:</label>&nbsp;&nbsp;<input type='text' min=0  name='ApdclId[]' id='apdclFlat' class='col-sm-3 mt-1' min=0 /></div>";
            //Flat view

            for (var i=1; numberOfBoxes >i; i++)
            {
                
                var boxesString="<div class='form-group  floordiv'> Floor -"+i+" <br><label>House Cover Land (sq f):</label><input type='number'  name='Amount[]'  id='value"+i+"' class='col-sm-3 mt-1' min=0 /></label> <label>APDCL ConsumerID:</label><input type='text' min=0  name='ApdclId[]' id='apdclid"+i+"' class='col-sm-3 mt-1' min=0 />  </div>";
            
                boxesHTML+=boxesString;
            }
            boxesHTML2+=boxesString1+boxesHTML;
            document.getElementById('floors2').innerHTML=boxesHTML2;
            
            // for(var i=1; numberOfBoxes >i; i++){
                // console.log(id);
                $('#apdclid0').rules("add", {
                        required: true,
                        minlength: 12,
                        maxlength: 12  
                    },);
            // }
        }
        
        
        
    });
    function validateFile(value,no)
    {
        var fileExtension = ['jpg', 'png', 'pdf', 'jpeg'];
        var filename = value;
        // Use a regular expression to trim everything before final dot
        var image_type = filename.type;
        var extension_split = image_type.split("/");
        var extension = extension_split[1];
        // alert(extension);   
        if(value.size > 0)
        {
            if ($.inArray(extension, fileExtension) == -1) {
                $('#'+no).val('');
                $('#err_'+no).text("Only these formats are allowed : "+fileExtension.join(', '));
            }
            else
            {
                var sizeInMb = value.size/1024; 
                // var sizeLimit= 1024*2; // if you want 5 MB // 2 
                var sizeLimit= 1024;
                if(sizeInMb > sizeLimit) {
                    $('#file_err').empty();
                    $('#'+no).val('');
                    $('#err_'+no).text('Sorry the file exceeds the maximum size of 1 Mb!');
                    return false;
                }
                else 
                {
                    $('#err_'+no).empty();
                    return true;
                }
            }
        }
        else{
            $('#'+no).val('');
            $('#err_'+no).text("File Size is 0 Kb Please Check Your file");
        }
        }

      function calVacantLand(HCLvalue){
          var AOL = parseFloat($("#areaofland").val());
          var HCL = parseFloat(HCLvalue);
          var UNIT =$("#howmanyflat").val();
        //   alert(UNIT);
        if(UNIT == ''){
            var UNIT = 1;
            var VLV = (AOL - HCL)/UNIT;
        }else{
            var VLV = (AOL - HCL)/UNIT;
        }
          $("#vacantland").val(VLV);
        }
        
        function clearVLV(){
            
            $("#vacantland").val('');
            //alert('ok');
        }
        function valuecheck(value)
        {
            var floors=$("#floors").val();
            var val=0;

            for (var i=1; i<floors; i++)
            {
                // console.log(i);

                var value = $("#value"+i).val();
                var val = val + Number(value)
            }
            console.log(val);

        }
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
    // function ShowHideDiv1() {
    //     var chkYes = document.getElementById("imaginary1");
    //     var dvPassport = document.getElementById("imaginaryyes").style.display = chkYes.checked ? "block" : "none";
    // }
    function ShowHideDiv2() {
        var chkYes = document.getElementById("machinery1");
        var dvPassport = document.getElementById("machineryyes").style.display = chkYes.checked ? "block" : "none";
    }
    function ShowHideDiv3(rcctype) {
        $('#floors').removeAttr('disabled');
        if(rcctype == 'Y'){
            var chkYes = document.getElementById("rcctype1");
            var dvPassport = document.getElementById("rcctypeyes").style.display = chkYes.checked ? "none" : "block";
            document.getElementById("howmanyflat").value = "";
            $("#mezz_div").css('display', '');
            $('#areaofland').val('');
            $('#floors').val('');
            $('#vacantland').val('');
            $('#hclmeasure').val('');
            $("#floors2").css('display', '');
            $("#flat").css('display', 'none');
            $("#hcl").css('display', 'none');
            $("#apdclFlat").css('display', 'none');
            $("#machinecost_div").css('display', '');
            $("#housephoto_div").css('display', '');
            $("#allotment_star").css('display', 'none');
            $("#builderallotment").rules( "remove" );

            $("#machine_star").css('display', 'none');
            $("#machinecost").rules( "remove" );

            // if($('#LandType').val()==33 || $('#LandType').val()==35)
            // {
                
            // }
            
        }
        if(rcctype == 'N'){
            var chkYes = document.getElementById("rcctype2");
            var dvPassport = document.getElementById("rcctypeyes").style.display = chkYes.checked ? "" : "none";
            $("#mezz_div").css('display', 'none');
            $('#floors').val('');
            $("#floors2").css('display', 'none');
            $("#flat").css('display', '');
                    $("#hcl").css('display','');
            $("#apdclFlat").css('display','');
            $("#apdclFlat").css('display','');
            $("#machinecost_div").css('display', 'none');
            $("#housephoto_div").css('display', 'none');

            if($('#LandType').val()==35)
            {
                $("#allotment_star").css('display', 'none');
                $("#builderallotment").rules( "remove" );
            }
            else{
                
                $("#allotment_star").css('display', '');
                $("#builderallotment").rules("add", {
                    required: true  
                },);
            }
            
        }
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


<script type="text/javascript">
    $(document).ready(function(){
            var BuildingUsage =$('#BuildingUsage').val();
            var BuildingType =$('#BuildingType').val();
            var LandType =$('#LandType').val();

            if(BuildingUsage == 382)
            {
                $("#rented_div").css('display', 'none');
                $("#comm_div").css('display', 'none');
                // alert(BuildingUsage);
            }
            if(BuildingUsage == 384)
            {
                $("#resi_div").css('display', 'none');
                $("#comm_div").css('display', 'none');
                // $("#residential").prop('disabled', true);
                // $("#commercial").prop('disabled', true);
                // alert(BuildingUsage);
            }
            if(BuildingUsage == 383)
            {
                $("#resi_div").css('display', 'none');
                $("#rented_div").css('display', 'none');
                // $("#residential").prop('disabled', true);
                // $("#rented_residential").prop('disabled', true);
                // alert(BuildingUsage);
            }
            if(BuildingUsage == 385)
            {
                $("#comm_div").css('display', 'none');
                // $("#commercial").prop('disabled', true);
                // alert(BuildingUsage);
            }
        switch(BuildingType){
            
            case '387':     //RCC
                var buildingtype="<label>Building Type:</label><input type='text'  name='buildingtypedisplay' id='buildingtypedisplay' value='RCC' class='col-sm-9 mt-1' disabled/><label>Own Building</label>&nbsp;&nbsp;<input type='radio' class='' name='rcctype' id='rcctype1' value='Y' onclick='ShowHideDiv3(this.value)'' />&nbsp;&nbsp;&nbsp;&nbsp;<label>Flat/Apartment</label>&nbsp;&nbsp;<input type='radio' class='' name='rcctype' id='rcctype2'  value='N' onclick='ShowHideDiv3(this.value)''/>";
                document.getElementById('buildingtype').innerHTML=buildingtype;

                $("#imag_div").css('display', 'none');
                if(LandType == 33) // EKSONIA LAND
                {
                    $("#namjari_div").css('display', 'none');
                    $("#permission_div").css('display', 'none');

                    $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                if(LandType == 34) // PATTA LAND
                {
                }
                if(LandType == 35) // GOVT. LAND
                {
                    $("#namjari_div").css('display', 'none');
                    $("#permission_div").css('display', 'none');
                    $("#allotment_star").css('display', 'none');
                    $("#builderallotment").rules( "remove" );

                    $("#affidavit_star").css('display', '');
                    $("#affidavit").rules("add", {
                        required: true  
                    },);

                     $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                break;
                
            case '388':     //SRCC
                var buildingtype="<label>Building Type:</label><input type='text'  name='buildingtypedisplay' id='buildingtypedisplay' value='SRCC' class='col-sm-9 mt-1' disabled/>";
                document.getElementById('buildingtype').innerHTML=buildingtype;

                $("#mezz_div").css('display', 'none');
                $("#flat").css('display', 'none');
                $("#hcl").css('display', 'none');
                $("#apdclFlat").css('display', 'none');
                $('#floors').removeAttr('disabled');

                $( "#machinecost" ).rules( "remove" );
                $( "#buildingpermission" ).rules( "remove" );
                $( "#builderallotment" ).rules( "remove" );
                $("#permission_star").css('display', 'none');
                $("#machine_star").css('display', 'none');
                $("#allotment_star").css('display', 'none');

                if(LandType == 35) // GOVT. LAND
                {
                    $("#namjari_star").css('display', 'none');
                    $("#namjari").rules( "remove" );

                    $("#affidavit_star").css('display', '');
                    $("#affidavit").rules("add", {
                        required: true  
                    },);

                     $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                if(LandType == 33)
                {
                    $("#namjari_star").css('display', 'none');
                    $("#namjari").rules( "remove" );

                    $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                break;
                    
            case '389': //ASSAM TYPE
                var buildingtype="<label>Building Type:</label><input type='text'  name='buildingtypedisplay' id='buildingtypedisplay' value='ASSAM TYPE HOUSE' class='col-sm-9 mt-1'disabled/>";
                document.getElementById('buildingtype').innerHTML=buildingtype;

                $("#floor_div").css('display', 'none');
                $("#athouse_div").css('display', '');
                $("#mezz_div").css('display', 'none');
                $("#park_div").css('display', 'none');
                $("#imag_div").css('display', 'none');
                $("#machine_div").css('display', 'none');

                if(LandType == 33) // EKSONIA LAND
                {
                    $("#namjari_div").css('display', 'none');
                    $("#permission_div").css('display', 'none');
                    $("#machinecost_div").css('display', 'none');
                    $("#allotment_div").css('display', 'none');

                    $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                if(LandType == 34) // PATTA LAND
                {
                    $("#permission_div").css('display', 'none');
                    $("#machinecost_div").css('display', 'none');
                    $("#allotment_div").css('display', 'none');
                }
                if(LandType == 35) // GOVT. LAND
                {
                    
                    $("#namjari_div").css('display', 'none');
                    $("#permission_div").css('display', 'none');
                    $("#machinecost_div").css('display', 'none');
                    $("#allotment_div").css('display', 'none');

                    $("#affidavit_star").css('display', '');
                    $("#affidavit").rules("add", {
                        required: true  
                    },);

                    $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                break;
                
            case '390':      //THATCHED HOUSE
                // alert('jsdjg');
                var buildingtype="<label>Building Type:</label><input type='text'  name='buildingtypedisplay' id='buildingtypedisplay' value='THATCHED HOUSE' class='col-sm-9 mt-1' disabled/>";
                document.getElementById('buildingtype').innerHTML=buildingtype;

                $("#floor_div").css('display', 'none');
                $("#athouse_div").css('display', '');
                $("#mezz_div").css('display', 'none');
                $("#park_div").css('display', 'none');
                $("#imag_div").css('display', 'none');
                $("#machine_div").css('display', 'none');
                if(LandType == 33) // EKSONIA LAND
                {
                    $("#namjari_div").css('display', 'none');
                    $("#permission_div").css('display', 'none');
                    $("#machinecost_div").css('display', 'none');
                    $("#allotment_div").css('display', 'none');

                    $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                if(LandType == 34) // PATTA LAND
                {
                    $("#permission_div").css('display', 'none');
                    $("#machinecost_div").css('display', 'none');
                    $("#allotment_div").css('display', 'none');
                }
                if(LandType == 35) // GOVT. LAND
                {
                    $("#namjari_div").css('display', 'none');
                    $("#permission_div").css('display', 'none');
                    $("#machinecost_div").css('display', 'none');
                    $("#allotment_div").css('display', 'none');

                    $("#affidavit_star").css('display', '');
                    $("#affidavit").rules("add", {
                        required: true  
                    },);

                    $("#saledeed_star").css('display', 'none');
                    $("#saledeed").rules( "remove" );
                }
                break;
            case '391':      //VACANT LAND
                // alert('jsdjg');
                var buildingtype="<label>Building Type:</label><input type='text'  name='buildingtypedisplay' id='buildingtypedisplay' value='VACANT LAND' class='col-sm-9 mt-1' disabled/>";
                document.getElementById('buildingtype').innerHTML=buildingtype;

                $("#floor_div").css('display', 'none');
                $("#athouse_div").css('display', '');
                $("#mezz_div").css('display', 'none');
                $("#park_div").css('display', 'none');
                $("#imag_div").css('display', 'none');
                $("#machine_div").css('display', 'none');
                if(LandType == 33) // EKSONIA LAND
                {
                    // $("#namjari_div").css('display', 'none');
                    // $("#permission_div").css('display', 'none');
                    // $("#machinecost_div").css('display', 'none');
                    // $("#allotment_div").css('display', 'none');
                    $("#namjari_star").css('display', 'none');
                    $("#saledeed_star").css('display', 'none');
                    $("#permission_star").css('display', 'none');
                     
                    $("#machine_star").css('display', 'none');
                    $("#allotment_star").css('display', 'none');
                    $("#affidavit_star").css('display', 'none');

                    $("#namjari").rules( "remove" );
                    $("#saledeed").rules( "remove" );
                    $("#buildingpermission").rules( "remove" );
                    $("#machinecost").rules( "remove" );
                    $("#builderallotment").rules( "remove" );

                }
                if(LandType == 34) // PATTA LAND
                {
                    // $("#permission_div").css('display', 'none');
                    // $("#machinecost_div").css('display', 'none');
                    // $("#allotment_div").css('display', 'none');
                    $("#namjari_star").css('display', 'none');
                    $("#saledeed_star").css('display', 'none');
                    $("#permission_star").css('display', 'none');
                    $("#machine_star").css('display', 'none');
                    $("#allotment_star").css('display', 'none');
                    $("#affidavit_star").css('display', 'none');

                    $("#namjari").rules( "remove" );
                    $("#saledeed").rules( "remove" );
                    $("#buildingpermission").rules( "remove" );
                    $("#machinecost").rules( "remove" );
                    $("#builderallotment").rules( "remove" );

                    
                }
                if(LandType == 35) // GOVT. LAND
                {
                    // $("#namjari_div").css('display', 'none');
                    // $("#permission_div").css('display', 'none');
                    // $("#machinecost_div").css('display', 'none');
                    // $("#allotment_div").css('display', 'none');
                    $("#namjari_star").css('display', 'none');
                    $("#saledeed_star").css('display', 'none');
                    $("#permission_star").css('display', 'none');
                    $("#machine_star").css('display', 'none');
                    $("#allotment_star").css('display', 'none');
                    $("#affidavit_star").css('display', '');

                    $("#namjari").rules( "remove" );
                    $("#saledeed").rules( "remove" );
                    $("#buildingpermission").rules( "remove" );
                    $("#machinecost").rules( "remove" );
                    $("#builderallotment").rules( "remove" );

                    $("#affidavit").rules("add", {
                        required: true  
                    },);
                }
                break;
            default:
                break;
        }
    });

    $(document).on('keypress','#floors',function(e){
        if($(e.target).prop('value').length>=2) {
            if(e.keyCode!=32)
            alert("Floor Count Cannot be more than 2 Digits");
                return false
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
            areaofland: {
                required: true
            },
            residential: {
                required: true
            },
            rented_residential: {
                required: true
            },
            commercial: {
                required: true
            },
            housecoverland: {
                required: true
            },
            Amount: {
                required: true
            },
            hclmeasure: {
                required: true
            },
            namjari:{
                required: true
            },
            saledeed:{
                required: true
            },
            buildingpermission:{
                required: true
            },

            machinecost :{
                required: true
            },

            builderallotment:{
                required: true  
            },
            idproof:{
                required: true  
            },
            buildingphoto:{
                required: true  
            },

            howmanyflat:{
                required: true  
            },      
            ApdclId: {
                required: true,
                minlength:12, 
                maxlength:12
            }

        }
    });
</script> 