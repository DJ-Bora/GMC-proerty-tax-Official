
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header') ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Money Receipt for Old User</h4></div>
					<form name="quickpay_money_receipt" method="post" action="<?php echo base_url('MoneyReceipt_generate/quickpay_money_receipt'); ?>">
                        <div class="row">
                            <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">
                                <div class="form-group">
                                    <label>Assessment Key :</label>
                                    <!-- <input type="text" class="form-control"	name="assmnt_key" value="55-88-10000150"> -->
                                    <input type="text" class="form-control"	name="assmnt_key" id="assmnt_key" value="">
                                    <span class="error" id="mobile_msg"></span>
                                </div>
                            </div>
                            <div class="form-group col-lg-4" id="otp_div" style="display: none; padding-top: 33px; padding-bottom: 20px;">
                                <div class="form-group">
                                    <label for="mob_otp">OTP <span class="required text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" name="mob_otp" id="mob_otp" placeholder="Enter OTP"
                                            class="form-control">
                                        <span class="input-group-prepend">
                                            <span class="input-group-text  btn btn-primary "
                                                style="background-color:#0d6efd !important;">
                                                <a class="text-white" onclick="verifyOTP()">Verify &nbsp;<i
                                                        class="fas fa-check text-white"></i></a>
                                            </span>
                                        </span>
                                    </div>
                                    <span id="otp-bar" class="text-success"></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-12 MT20" id="button" style="padding-left: 29px;">
                            <!-- <input type="button" value="&nbsp;Go &nbsp;"  onclick="fnGoToResultPage()" class="btn text-white" style="background-color: #2a75bb;"> -->
                            <input type="button" value="&nbsp;Check &nbsp;"  onclick="send_otp()" class="btn text-white" style="background-color: #2a75bb;">
                            <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                            <input type="submit" id="submit" disabled="true" hidden class="btn btn-default">        
                        </div>
                    </form>
                    <form name="transaction_id_check" method="post" action="<?php echo base_url('MoneyReceipt_generate/transaction_id_check'); ?>">
                        <div class="row">
                            <div class="form-group col-lg-4" id="transaction_id" style="display:none; padding-bottom: 20px;">
                                <div class="form-group">
                                    <label for="transaction_id">Bank Transaction Id</label>
                                    <div class="input-group">
                                        <input type="text" name="transaction_id" id="transaction_id" placeholder="Enter Transaction Id"
                                        class="form-control">
                                        <!-- <span class="input-group-prepend">
                                            <span class="input-group-text  btn btn-primary "
                                            style="background-color:#0d6efd !important;">
                                            <a class="text-white" onclick="verifyOTP()">check &nbsp;</a>
                                        </span>
                                    </span> -->
                                    <!-- <input type="submit" value="check" class="btn btn-primary">         -->
                                    <!-- <br> -->
                                </div>
                                <br>
                                <input type="button" value="&nbsp;check &nbsp;"  onclick="fnGoToResultPage()" class="btn text-white" style="background-color: #2a75bb;">
                                <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">
                                    <span id="otp-bar" class="text-success"></span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include viewPath('footer') ?>
<script type="text/javascript">

    function fnValidate()
    {
        if(document.transaction_id_check.transaction_id.value == '')
        {
            alert("Please enter the Transaction Id!");
            document.transaction_id_check.transaction_id.focus();
            return false;
        }
        return true;
    }

    function fnGoToResultPage()
    {
        if( fnValidate()){
            document.transaction_id_check.submit();
            // alert('ewe');
        }
    }

function send_otp()
{
    // var mobile_no = $('#mobile_no').val();
    var assess_id = $('#assmnt_key').val();

    $('#otp_div').css('display', 'none');
    
    if (assess_id != '') {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>MoneyReceipt_generate/get_otp_by_ass_id",
            dataType: "json",
            data: "assess_id=" + assess_id,
            success: function(response) {
                $('#mobile_msg').empty();
                console.log(response.message);
                if (response.status == true) {
                    $('#otp_div').css('display', '');
                    $('#mobile_msg').html("<label style='color:green'>" + response.message + "</label>  ");
                } 
                else if(response.status == 3)
                {
                    $('#otp_div').css('display', 'none');
                    $('#button').css('display', 'none');
                    $('#mobile_msg').html("<label style='color:red'>" + response.message + "</label>  ");
                    $('#transaction_id').css('display', '');

                }
                else {
                    $('#otp_div').css('display', 'none');
                    $('#mobile_msg').html(
                        "<label style='color:red'>" + response.message + "</label>  ");
                }
            }
        });
    }
     else {
        $('#hid_div').css('display', 'none');
        $('#otp_div').css('display', 'none');
        $('#notification').empty();
        $('#mobile_msg').empty().html("<label style='color:red'>Please enter a valid Assessment Key</b></label>  ");
    }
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
            $('#submit').removeAttr('disabled');
            $('#submit').trigger("click");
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
       
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/toastr/toastr.min.js"></script>

<script type="text/javascript">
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
