<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'includes/header.php' ?>

<div class="container">
    <div class="card" style="width: 100%;">
        
        <div class="card-body">
        <div class="form-group col-lg-4">
        <input type="hidden" id="user_id" value="<?php echo $username?>">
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


        </div>
    </div>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script type="text/javascript">
    function sendOTP()
    { 

        var number = $('#mobilenumber').val();//alert(number.length);
        if(number!='' && number.length==10){

        $.ajax({
            type: 'POST',
            url:"<?php echo base_url(); ?>Login/getotp",
            dataType:'JSON',
            data: { number: number },
            success: function (response) {
                // console.log(response);
                if (response.status == true) {
                    $('#notification-bar').html("<label style='color:green'>" + response.message + "</b></label>  ");
                } 
                else {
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


function verifyOTP(){

    var uid = $('#user_id').val();
  var number = $('#mobilenumber').val();
  if(number!='')
  {
    var otp = $('#mob_otp').val();//alert(number);
    $.ajax({
      type: 'POST',
      url:"<?php echo base_url(); ?>Login/verify_otp",
      dataType:'JSON',
      data: { number: number, otp:otp, uid:uid },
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
          
          window.location.href = "http://localhost/ptax_old/AssessementController";
        }
      }
    });
  }
  else
  {
    $('#mobile_msg').empty().html("<label style='color:red'>Please enter a mobile number</b></label>  ");
  }

}
</script>