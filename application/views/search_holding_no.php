<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; ">
                    <h4>Search Your Holding No</h4>
                </div>
                <form name="search" method="post" action="">
                    <div class="row col-lg-12">
                        <div class="form-group col-lg-3 col-sm-2">
                            <label class=" form-control-label">Search By</label>
                            <select name="Search" id="Search" class=" form-control col-sm-12 ms-4">
                                <option selected disabled>SELECT</option>
                                <option value="1">Name</option>
                                <option value="2">Mobile Number</option>
                                <option value="3">Holding No</option>
                            </select>
                        </div>
                    </div>
                </form>
                <div class="row col-lg-12" id="name_div" style="display: none;">
                    <div class="col-md-4">
                        <div class="form-group">
                            <form method="post" action="<?php echo base_url('Search_Holding_no/name_check');?>">
                                <label>Enter Your Name :</label>
                                <input type="text" class="form-control" name="name_search" id="name_search">
                                <span class="error" id="Name_msg"></span>
                                <br>
                                <input type="submit" value="&nbsp;Check &nbsp;" class="btn btn-primary">
                                <input type="button" value="Cancel" onclick="javascript:history.go(-1)"
                                    class="btn btn-default">
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row col-lg-12" id="holding_div" style="display: none;">
                    <div class="col-md-4">
                        <div class="form-group">
                            <form method="post" action="<?php echo base_url('Search_Holding_no/holding_search');?>">
                                <label>Enter Your Holding No. :</label>
                                <input type="text" class="form-control" name="holding_search" id="holding_search">
                                <span class="error" id="Name_msg"></span>
                                <br>
                                <input type="submit" value="&nbsp;Check &nbsp;" class="btn btn-primary">
                                <input type="button" value="Cancel" onclick="javascript:history.go(-1)"
                                    class="btn btn-default">
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row col-lg-12" id="mobile_div" >
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Enter Your Mobile No :</label>
                            <input type="number" class="form-control" name="mobile_no" id="mobile_no">
                            <span class="error" id="mobile_msg"></span>
                            <br>
                            <input type="submit" value="&nbsp;Check &nbsp;" class="btn btn-primary"
                                onclick="send_otp()">
                            <input type="button" value="Cancel" onclick="javascript:history.go(-1)"
                                class="btn btn-default">
                        </div>
                    </div>
                    <div class="form-group col-lg-4" id="otp_div" style="display: none">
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
                    <label id="success_msg" style="color:green; font-size:30px;"><?=$msg?></label>
                    <!-- <div class="col-md-12" id="hid_div" style="display: none;">
                        <span id="notification-bar"></span>
                        <span id="msg"></span>
                    </div> -->
                </div>
                <div class="row">
                    <div class="col-md-12" id="hid_div" style="display: none;">
                        <table class="table table-bordered table-striped" id="tableid">
                            <thead>
                                <th>Assessment Key</th>
                                <th>Holding No.</th>
                                <th>Owner Name</th> 
                                <th>Guardian Name</th> 
                                <th>Address</th> 
                                <th>Mobile No</th> 
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span id="td1"></span></td>
                                    <td><span id="td2"></span></td>
                                    <td><span id="td3"></span></td>
                                    <td><span id="td4"></span></td>
                                    <td><span id="td5"></span></td>
                                    <td><span id="td6"></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<?php include 'footer.php' ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script>

function send_otp() {
    var mobile_no = $('#mobile_no').val();

    $('#otp_div').css('display', '');

    if (mobile_no != '' && mobile_no.length == 10) {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>Search_Holding_no/get_otp",
            dataType: "json",
            data: "mobile_no=" + mobile_no,
            success: function(response) {
                $('#mobile_msg').empty();
                console.log(response.message);
                if (response.status == true) {
                    $('#hid_div').css('display', 'none');
                    $('#otp_div').css('display', '');
                    $('#mobile_msg').html("<label style='color:green'>" + response.message + "</label>  ");
                } else if (response.status == 'other') {

                    $('#hid_div').css('display', '');
                    $('#otp_div').css('display', 'none');
                    $('#notification-bar').html(
                        "<span class='badge badge-warning' style='font-size:20px;'>" + response
                        .message + "</span>  ");
                    // check();
                } else {
                    $('#hid_div').css('display', '');
                    $('#otp_div').css('display', 'none');
                    $('#notification-bar').html(
                        "<span class='badge badge-danger' style='font-size:20px;'>" + response.message +
                        "</span>  ");
                    check();
                }
            }
        });
    }
    if (mobile_no == '') {
        $('#hid_div').css('display', 'none');
        $('#otp_div').css('display', 'none');
        $('#notification').empty();
        $('#mobile_msg').empty().html("<label style='color:red'>Please enter a valid mobile number</b></label>  ");
    } else {
        $('#hid_div').css('display', 'none');
        $('#otp_div').css('display', 'none');
        $('#notification').empty();
        $('#mobile_msg').empty().html("<label style='color:red'>Please enter a valid mobile number</b></label>  ");
    }

}



function verifyOTP() {

    var mobile_no = $('#mobile_no').val();
    if (mobile_no != '') {
        var otp = $('#mob_otp').val(); //alert(number);
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Search_Holding_no/verify_otp",
            dataType: 'JSON',
            data: {
                number: mobile_no,
                otp: otp
            },
            success: function(response) {
                console.log(response);
                if (response.status == false) { //alert(response.status);
                    $('#otp-bar').html(response.message);
                    $('#hid_div').css('display', 'none');

                    $('#msg').css('display', 'none');
                    $('#success_msg').css('display', 'none');

                } else {
                    $('#otp-bar').empty().html('OTP verified successfully');
                    // $('#notification-bar').css('display', '');
                    // $('#notification-bar').html("<h3 style='color:green'>Your Assessment Key is:<b>" +
                    //     response.ass_key +
                    //     "</b></h3><br><h3 style='color:green'>Your Holding No is:<b>" + response
                    //     .holdingno + "</b></h3>");
                    $('#hid_div').css('display', '');
                    $('#td1').html(response.ass_key);
                    $('#td2').html(response.holdingno);
                    $('#td3').html(response.OwnerName);
                    $('#td4').html(response.FatherName);
                    $('#td5').html(response.PresentAddress);
                    $('#td6').html(response.MobileNo);


                }
            }
        });
    } else {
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