
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<style>
  .error{
    color:red;
  }
  .mapp:hover{
    color: red;
  }
</style>
<div class="container">
      <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Self-Assessment</h4>

                <?php
                  // echo $csc;
                  if($csc == 'CSC')
                  {
                    ?>
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="float: right;">
                            CSC
                        </button>
                    <div class="dropdown-menu dropdown-menu-right">
                            <?php if(isset($_SESSION['csc']['user'] ) && !empty($_SESSION['csc']['user'] )){ ?>
                                <div class="row">
                                    <ul class="navbar-nav ml-auto">
                                        <li class="nav-item">
                                            <!-- <img src="<?=STYLE_URL;?>assets/images/csc.png"> -->
                                        <!-- </li> -->
                                        <li class="nav-item">
                                            <ul class="navbar-nav ml-auto mt-3 mt-lg-0">
                                                <li class="nav-item px-lg-2 dropdown d-menu">
                                                    <a class="nav-link dropdown-toggle" href="#" id="dropdown01"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="d-inline-block d-lg-none icon-width">
                                                            <i class="far fa-caret-square-down"></i></span>Hi , <b><?=$_SESSION['csc']['user']->username;?></b>
                                                            <polyline points="6 9 12 15 18 9"></polyline></svg>
                                                    </a>
                                                    <div class="dropdown-menu shadow-sm sm-menu" aria-labelledby="dropdown01">
                                                        <a class="dropdown-item"
                                                            href="<?=base_url('Csc/csclogout');?>">Logout</a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <?php }else{?>
                                <a href="<?=base_url('Csc/csclogin');?>">Login<img src="<?=STYLE_URL;?>assets/images/login.png"></a>
                                <?php }?>
                        </div>
                     <!-- <a class="dropdown-item" href="<?=base_url('Csc/csclogout');?>">Logout</a> -->
              <?php
                  }
              ?>
            
            </div>




           <form method="post"  action="<?php echo base_url('Selfassesment/assessment_record_step1');?>" class="comment_form" id="AssessmentCreation" name="AssessmentCreation" enctype="multipart/form-data">
            <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h4 >Owner Details</h4>
                            </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Owner Name<span style="color: red;"> *</span></label>
                              <input type="text" name="ownername" id="ownername" placeholder="Enter Your Name" class="form-control">
                          </div>
                          <div class="form-group col-lg-5 col-sm-12">
                            <label class=" form-control-label" name="guardlabel" >Father's/ Husband's/ Guardian Name <span style="color: red;">*</span></label>
                            <div class="row">
                            <select class="col-sm-3 form-control ms-4" name="generalFlag">
                              <option selected disabled>SELECT</option>
                              <option value="FATHER">FATHER</option>
                              <option value="HUSBAND">HUSBAND</option>
                              <option value="GUARDIAN">GUARDIAN</option>
                            </select>
                            <input type="text" name="guardname" id="guardname" placeholder="Enter Your Guardian Name" class="col-lg-9 form-control">
                            </div>
                          </div>
                          <div class="form-group col-lg-3 col-sm-2">
                            <label class=" form-control-label" >Gender</label>
                            <select  name="gender" id="gender" class=" form-control col-sm-12 ms-4" >
                              <option selected disabled>SELECT</option>
                              <option value="MALE">MALE</option>
                              <option value="FEMALE">FEMALE</option>
                              <option value="OTHERS">OTHERS</option>
                            </select>
                          </div>
                          <!-- <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Dath of Birth</label>
                              <input type="date" name="dob" id="dob" placeholder="" class="form-control">
                          </div> -->
            </div>
            <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h4 >Property Details</h4>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Old Ward Nos. : <span style="color: red;">*</span></label>
                                <select  name="wardno" id="wardno" class=" form-control col-sm-12 ms-4" >
                                  <option value="" selected disable>SELECT</option>
                                  <?php 
                                    foreach($ward as $row)
                                    { 
                                      echo '<option id="'. $row->ZoneId.'" value="'. $row->Name_Old.'">'. $row->Name_Old  .'</option>';
                                    }
                                    ?> 
                                </select>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >New Ward Nos. : <span style="color: red;">*</span></label>
                                <select  name="wardnonew" id="wardnonew" class=" form-control col-sm-12 ms-4" >
                                  <option value="" selected disable>SELECT</option>
                                </select>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Zone : <span style="color: red;">*</span></label>
                                <input type="zone" name="zone" id="zone" placeholder="Select Your Zone." class="form-control" readonly>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Road Name : <span style="color: red;">*</span></label>
                                <select  name="roadname" id="roadname" class=" form-control col-sm-12 ms-4" >
                                  <option value="" selected disable>SELECT</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Road No. <span style="color: red;">*</span></label>
                              <input type="text" name="roadno" id="roadno" placeholder="Enter Your Road No." class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Lane</label>
                                <input type="text" name="lane" id="lane" placeholder="Enter Your Lane No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" >By lane</label>
                                <input type="text" name="bylane" id="bylane" placeholder="Enter Your By lane No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >Land Type : <span style="color: red;">*</span></label>
                                  <select  name="landtype" id="landtype"  class=" form-control col-sm-12 ms-4" >
                                    <option >SELECT</option>
                                  </select>
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Dag No <span id="dag" style="color: red; display: none;">*</span></label>
                                <input type="number" name="dagno" id="dagno" placeholder="Enter Your Dag No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Patta No <span id="patta" style="color: red; display: none;">*</span></label></label>
                                <input type="number" name="pattano" id="pattano" placeholder="Enter Your Patta No" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                                <label class=" form-control-label" >LandMark <span style="color: red;">*</span></label>
                                <input type="text" name="location" id="location" placeholder="Enter Your Location" class="form-control">
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" >House No.</label>
                              <input type="text" name="houseno" id="houseno" placeholder="Enter Your House No" class="form-control">
                            </div>
            </div>
            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h4>Construction details</h4>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Year of Construction <span style="color: red;">*</span></label>
                                <!-- <input type="number" name="yearofconstruction" id="yearofconstruction" placeholder="Enter Year of Construction" class="form-control" min=0> -->
                                <select  name="yearofconstruction" id="yearofconstruction" class=" form-control col-sm-12 ms-4" >
                                      <option selected disabled>SELECT</option>

                                      <?php foreach ($wef_years as $year){ ?>
                                          <option value="<?php echo $year?>"><?php echo $year?></option>    
                                      <?php }?>
                                      
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >W.E.F <span style="color: red;">*</span></label>
                                <i class="fas fa-info-circle text-primary" data-toggle="tooltip" data-placement="right" 
                                  title="Property Tax effect from"></i>
                                <select  name="wef" id="wef" class=" form-control col-sm-12 ms-4" >
                                      <option selected disabled>SELECT</option>

                                      <?php foreach ($wef_years as $year){ ?>
                                          <option value="<?php echo $year?>"><?php echo $year?></option>    
                                      <?php }?>
                                      
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >Date Of Assessment <span style="color: red;">*</span></label>
                                  <!-- <input type="date" name="dateofassesment" id="dateofassesment" placeholder="Enter Apdcl-No" class="form-control" > -->
                                  <input class="form-control" name="dateofassesment" id="dateofassesment" placeholder="12-04-2016" required=""disabled value="<?php
                                  // Set the new timezone
                                  date_default_timezone_set('Asia/Kolkata');
                                  $date = date('d-m-Y');
                                  echo $date;
                                  ?>">
                              </div>
                              <!-- <input type="hidden" name="dateofassesment" id="dateofassesment" placeholder="Enter Apdcl-No" class="form-control"> -->
    
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >Building Type : <span style="color: red;">*</span></label>
                                  <select  name="buildingtype" id="buildingtype"  class=" form-control col-sm-12 ms-4" >
                                    <option selected disabled>SELECT</option>
                                   
                                  </select>
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >Building Usage : <span style="color: red;">*</span></label>
                                  <select  name="buildingusage" id="buildingusage"  class=" form-control col-sm-12 ms-4" >
                                    <option selected disabled>SELECT</option>
                                   
                                  </select>
                              </div>
            </div>
            
            <div class="row">
                              <div class="card-header col-lg-12 col-sm-12">
                                <h4>Contact details</h4>
                              </div>
                             <div class="form-group col-lg-4">
                                <div class="form-group">
                                  <label for="mobilenumber">Mobile No. <span class="required text-danger">*</span></label>
                                  <div class="input-group">
                                    <input type="text" name="mobilenumber" id="mobilenumber" placeholder="Enter Your Mobile No." class="form-control">
                                        <span class="input-group-prepend" >
                                            <span class="input-group-text  btn btn-primary "style="background-color:#0d6efd !important;">
                                                <a  class="text-white"  onclick="sendOTP()" >Get OTP</a>
                                            </span>
                                        </span>                                        
                                    </div>

                                    <span class="error" id="mobile_msg"></span>
                                    <span class="error" id="msg"></span>
                                    <span id="notification-bar"></span>
                                </div>
                              </div>
                              <div class="form-group col-lg-4">
                                <div class="form-group">
                                  <label for="mob_otp">OTP <span class="required text-danger">*</span></label>
                                  <div class="input-group">
                                    <input type="text" name="mob_otp" id="mob_otp" placeholder="Enter OTP" class="form-control">
                                        <span class="input-group-prepend" >
                                            <span class="input-group-text  btn btn-primary "style="background-color:#0d6efd !important;">
                                                <a  class="text-white"  onclick="verifyOTP()" >Verify &nbsp;<i class="fas fa-check text-white"></i></a>
                                            </span>
                                        </span>                                        
                                    </div>

                                    <span id="otp-bar" class="text-success"></span>
                                </div>
                                     
                              </div>

                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >Land Line No.</label>
                                  <input type="text" name="landlineno" id="landlineno" placeholder="Enter Your Land Line No" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Email ID 1:</label>
                                <input type="text" name="EmailID1" id="EmailID1" placeholder="Enter Your EmailID 1" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Email ID 2:</label>
                                <input type="text" name="EmailID2" id="EmailID2" placeholder="Enter Your EmailID 2" class="form-control">
                              </div>
                              <div class="form-group col-lg-4">
                              </div>
                              <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >Permanent Address <span style="color: red;">*</span></label>
                                  <textarea name="parmanentaddress" id="parmanentaddress" placeholder="Enter Your Permanent Address" cols="30" rows="2" class="form-control" style="resize: none;"></textarea>
                                  <!-- <input type="text" name="parmanentaddress" id="parmanentaddress" placeholder="Enter Your Permanent Address" class="form-control"> -->
                              </div>
                              <div class="form-group col-lg-4">
                                <label class=" form-control-label" >Present Staying Address <span style="color: red;">*</span>  <input type="checkbox" id="filladdress" name="filladdress"/></label>
                                <textarea name="presentaddress" id="presentaddress" placeholder="Enter Your Present Staying Address" cols="30" rows="2" class="form-control" style="resize: none;"></textarea>
                                  <!-- <input type="text" name="presentaddress" id="presentaddress" placeholder="Enter Your Present Staying Address" class="form-control"> -->
                              </div>
                                <div class="form-group col-lg-4">
                                  <div class="form-group">
                                    <label for="showlocation">Location <span class="required text-danger">*</span></label>
                                    <div class="input-group">
                                      <input type="text" name="showlocation" id="showlocation" placeholder="Enter Your Location" class="form-control">
                                      <input type="hidden" name="livelocation" id="livelocation" placeholder="Enter Your Location" class="form-control">
                                          <span class="input-group-prepend">
                                              <span class="input-group-text">
                                                  <a onclick="getLocation()" data-toggle="tooltip" data-placement="top" title="Fetch Location"><i class="fas fa-map mapp"></i></a>
                                              </span>
                                          </span>                                        
                                      </div>
                                  </div>
                                </div>
                                <!-- <div class="form-group col-lg-4"> -->
                                  <!-- <label class=" form-control-label" >&nbsp;</label><br> -->
                                  <!-- <input type="button" name="button" class="btn btn-primary" onclick="getLocation()" value="get"> -->
                                  <!-- <img src="<?php echo STYLE_URL; ?>assets/img/locationicon.jpg" style="width: 45px;padding-top: 22px;" onclick="getLocation()"/>
                                </div> -->
                               <!--  <div class="form-group col-lg-4">
                                  <label class=" form-control-label" >House No</label>
                                  <input type="text" name="HouseNo" id="HouseNo" placeholder="Enter Your House No" class="form-control">
                                </div> -->

                                <!-- <input type="hidden" name="HouseNo" id="HouseNo" placeholder="Enter Your House No" class="form-control">

                                <input type="hidden" name="g_zone_hid" id="g_zone_hid"> -->
            </div>


            <div class="row">
                        <div class="col-lg-12 col-sm-12">
                        <input type="submit" name="submit" class="btn btn-primary" value="Next >>" id="step1" >
                        </div>
            </div>
                        
          </form>
        </div>
      </div>
      <input type="button" name="raise_querry" hidden class="btn btn-warning form-control" id="data" value="data" data-toggle="modal" data-target="#modal_data">
      <!-- model -->
      <div class="modal fade" id="modal_data" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title"></h4>
            </div>

            <form method="post" id="obj_form" name="obj_form" action="<?php echo base_url('Selfassesment');?>" class="comment_form"  enctype="multipart/form-data" >

              <div class="modal-body">
                <div class="row">
                    <div class="form-group col-lg-12">
                        <div class="row">
                              <div class="form-group col-md-12">
                                <label for="apdcl">APDCL Consumer No. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                  <input type="text" name="apdcl" id="apdcl" placeholder="Enter APDCL Consumer No."  class="col-md-4"><br><br>
                                <label for="assmt_id">GMC Property Assessment No.</label>
                                  <input type="text" name="assmt_id" id="assmt_id" placeholder="Eg. :- 31-23-1******2" class="col-md-4" onkeyup="div_hide();">
                              </div>
                        </div>
                    </div>
                </div>
              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:history.go(-1)"></button>
                <button type="submit" class="btn btn-primary" data-dismiss="modal" id="dec_submit" disabled="true">Submit</button>

              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- model -->
</div>

                              
<?php include 'footer.php' ?>
<script>  

function sendOTP()
{ 
    // $("#otp_check").css("display", "none");
    // $('#mobilenumber').keyup(function(){
        var mobilenumber = $('#mobilenumber').val();

        var length = mobilenumber.length;
        console.log(length);

        if(length == 10){
          $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>Selfassesment/check_mobileno_availability",
            dataType: "json",
            data: "mobilenumber="+mobilenumber,                     
            success: function(data){
              if(data.flag == true){
                $('#msg').html("<label style='color:red'>"+data.message+"</label>");
                // $('#step1').attr('disabled', true);
                // $("#otp_check").css("display", "none");
              }
              else {
                $('#msg').html("<label style='color:green'>"+data.message+"</label>");
                // $('#step1').attr('disabled', false);
                window.setTimeout( function() { $('#msg').html("") }, 3500 );
                // $("#otp_check").css("display", "");
                var number = $('#mobilenumber').val();//alert(number.length);
                if(number!='' && number.length==10){

                $.ajax({
                  type: 'POST',
                  url:"<?php echo base_url(); ?>Selfassesment/getotp",
                  dataType:'JSON',
                  data: { number: number },
                  success: function (response) {
                    // console.log(response);
                    if (response.status == true) {
                      // if(response.data)
                      // {
                      //   window.location = base_url+response.data;
                      // }
                      $('#notification-bar').html("<label style='color:green'>" + response.message + "</b></label>  ");
                    } else {
                      // $('#notification-bar_captcha').hide();
                      $('#notification-bar').empty().html("<label style='color:red'>" + response.message + "</b></label>  ");
                    }
                  }
                });
              }
              else
              {
                $('#mobile_msg').empty().html("<label style='color:red'>Please enter a valid mobile number</b></label>  ");
              }
              }
            }
          });
        }
//      });
}


function verifyOTP(){


  var number = $('#mobilenumber').val();
  if(number!='')
  {
    var otp = $('#mob_otp').val();//alert(number);
    $.ajax({
      type: 'POST',
      url:"<?php echo base_url(); ?>Selfassesment/verify_otp",
      dataType:'JSON',
      data: { number: number, otp:otp },
      success: function (response) {
        console.log(response);
        if (response.status==false) { //alert(response.status);
          $('#otp-bar').html(response.message);
        } else { 
          $('#otp-bar').empty().html('OTP verified successfully');
          $('#mob_otp').attr('readonly',true);
          $('.mob_otp').attr('disabled',true);
          $('#mobilenumber').attr('readonly',true);
          $('#step1').removeAttr('disabled');
        }
      }
    });
  }
  else
  {
    $('#mobile_msg').empty().html("<label style='color:red'>Please enter a mobile number</b></label>  ");
  }

}



var x = document.getElementById("showlocation");
var y = document.getElementById("livelocation");

function div_hide(){
     $('#dec_submit').removeAttr('disabled');
}

function getLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(showPosition);
  } else { 
    x.innerHTML = "Geolocation is not supported by this browser.";
  }
}

function showPosition(position) {
  x.value ="Lat: "+position.coords.latitude + ", Lon: " + position.coords.longitude;
  y.value =position.coords.latitude + "," + position.coords.longitude;
            // console.log(position.coords.latitude)
            // console.log(position.coords.longitude)
}
</script>

<script>
  $(document).ready(function(){

    $("#data").trigger('click');

    $("#filladdress").on("click", function(){
         if (this.checked) { 
                $("#presentaddress").val($("#parmanentaddress").val());                         
    }
    else {
        $("#presentaddress").val('');        
    }
    });
    $('#landtype').on('change', function(){
      // 676
      if(this.value == 34){
        // alert(this.value); //or alert($(this).val());
        $("#dagno").addClass("required");
        $("#dag").css("display", "");
        
        $("#pattano").addClass("required");
        $("#patta").css("display", "");
      }
      else{
        $("#dagno").removeClass("required");
        $("#dag").css("display", "none");
        $("#pattano").removeClass("required");
        $("#patta").css("display", "none");
      }
    });
});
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
        $("#landtype").html(data);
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
        $("#buildingtype").html(data);
       // $('#buildingtype').html('<option value="" >SELECT</option>')
      }
    })

  }


  function loadBuildingUsage(){

    // alert('ghsgd');

    $.ajax({
      url:"<?php echo base_url(); ?>Selfassesment/fetch_build_usage",
      method: "GET",
      success: function(data)
      {
        // console.log(data);
        $("#buildingusage").html(data);
       // $('#buildingtype').html('<option value="" >SELECT</option>')
      }
    })

  }

  $('#wardno').change(function(){
    var ward_id =$('#wardno').find('option:selected').attr('id');
    var ward_name =$('#wardno').val();
      // console.log(ward_id);
      // console.log(ward_name);
    if (ward_id != '')
    {
      $.ajax({
        url:"<?php echo base_url(); ?>Selfassesment/fetch_zone",
        method: "POST",
        data:{ward_id: ward_id},
        success: function(data)
        {
          // console.log(data);
          $("#zone").val(data.trim());

          get_road_name(ward_name,data.trim());

        }
      })
    }
    if(ward_name != '')
    {
      $.ajax({
        url:"<?php echo base_url(); ?>Selfassesment/fetch_new_ward",
        method: "POST",
        data:{ward_name: ward_name},
        success: function(data)
        {
          console.log(data);
          $("#wardnonew").html(data);

          // get_road_name(ward_name,data.trim());

        }
      })
    }
  })
  function get_road_name(ward_name,zone_name){

    if (ward_name != '')
    {
      $.ajax({
        url:"<?php echo base_url(); ?>Selfassesment/fetch_road",
        method: "POST",
        data:{zone:zone_name,ward:ward_name},
        success: function(data)
        {
          // console.log(data);
          $("#roadname").html(data);
        }
      })
  }
}
    
  $('#roadname').change(function(){
    var road_name =$( "#roadname option:selected" ).text();
    // alert(road_name);  
    if (road_name != '')
    {
      $.ajax({
        url:"<?php echo base_url(); ?>Selfassesment/fetch_road_no",
        method: "POST",
        data:{road:road_name},
        success: function(data)
        {
          // console.log(data);
          $("#roadno").val(data.trim());
        }
      })
    }
 })


</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script type="text/javascript">
  $("#AssessmentCreation").validate({

    errorPlacement: function(label, element) {
            label.addClass('arrow');
            label.insertAfter(element);
        },
    wrapper: 'span',

    rules: {
      ownername: {
        required: true
      },
      guardname: {
        required: true
      },
      zone: {
        required: true
      },
      wardno: {
        required: true
        // digits: true
      },
      roadname: {
        required: true
      },
      roadno: {
        required: true
      },
      landtype: {
        required: true
      },
      location: {
        required: true
      },
      qtr: {
        required: true
      },
      yearofconstruction: {
        required: true
      },
      wef: {
        required: true
      },
      buildingtype: {
        required: true
      },
      buildingusage: {
        required: true
      },
      mobilenumber: {
        required: true,
        digits: true,
        minlength:10, 
        maxlength:10
      },
      EmailID1: {
        email: true
      },
      parmanentaddress: {
        required: true
      },
      presentaddress: {
        required: true
      },
      // wardnonew: {
        // required: true
      // },
      showlocation: {
        required: true
      } 
      
    }
  });

  $("#obj_form").validate({

    errorPlacement: function(label, element) {
            label.addClass('arrow');
            label.insertAfter(element);
        },
    wrapper: 'span',

    rules: {
      
      apdcl: {
        required: true
      },
      assmt_id: {
        required: true
      }
    }
  });
</script> 