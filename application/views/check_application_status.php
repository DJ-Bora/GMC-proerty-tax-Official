
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Application Status Check</h4></div>
					<form name="payBillsDefault" method="post" action="">
                        <input type="hidden" name="bill_no"  class="form-control" onchange="isSpecialCharacter(this)" maxlength="15" >
                        <input type="hidden" name="typeapp">
                        <input type="hidden" name="type">
                        <div class="row">
                            <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">
                                <div class="form-group">
                                    <label>Enter Your Reference No :</label>
                                    <input type="text" class="form-control"	name="reference_no" id="reference_no">
                                    <span id="notification-bar"></span>
                                    <br>
                                    <input type="button" value="&nbsp;Check &nbsp;"class="btn btn-primary" onclick="send_otp()">
                                    <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                                </div>
                                <!-- <div class="col-lg-12 MT20"style="padding-left: 29px;"> -->
                                    <!-- </div> -->
                                </div>
                                <div class="form-group col-lg-4" id="otp_div" style="padding-top: 33px; padding-bottom: 20px; display: none">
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
                            <label  id="success_msg" style="color:green; font-size:30px;"><?=$msg?></label>
                            <p id="no_data_found"></P>
                            <div class="col-md-12" id="hid_div" style="display: none;">
                            <table class="table table-bordered table-striped" id="tableid">
                                <thead>
                                    <th>Referance No</th>
                                    <th>Applied By</th>
                                    <th>Status</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span id="td1"></span></td>
                                        <td><span id="td2"></span></td>
                                        <td><span id="td3"></span></td>
                                    </tr>
                                </tbody>
                            </table>
                            <p id="msg"></P>
                        </div>
                    </form>
                    <form name="require_doc_uplode" method="post" action="reupload_doc" enctype="multipart/form-data" type="post">
                        <input type="hidden" name="ass_key" id="ass_key" value="">
                        <div id="required_docs">
                        </div>
                        <div id="submit_doc">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script>

function send_otp()
{
    var reference_no = $('#reference_no').val();
    
    $('#otp_div').css('display','');
    
    if (reference_no == '')
    {
        $('#hid_div').css('display','none');
        $('#otp_div').css('display','none');
        $('#no_data_found').css('display','none');
    }
    else{
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>Selfassesment/status_get_opt",
            dataType: "json",
            data: "reference_no="+reference_no,                     
            success: function(response){
                console.log(response.message);
                if (response.status == true) {
                            $('#otp_div').css('display','');
                            $('#notification-bar').html("<label style='color:green'>" + response.message + "</b></label>  ");
                        } 
                else {
                    $('#otp_div').css('display','none');
                    $('#notification-bar').html("<label style='color:green'>" + response.message + "</b></label>  ");
                    check();
                }
            }  
        });
    }   
}
function verifyOTP(){

    var reference_no = $('#reference_no').val();
    if(reference_no!='')
    {
    var otp = $('#mob_otp').val();//alert(number);
    $.ajax({
        type: 'POST',
        url:"<?php echo base_url(); ?>Selfassesment/status_verify_otp",
        dataType:'JSON',
        data: { number: reference_no, otp:otp },
        success: function (response) {
        console.log(response);
        if (response.status==false) { //alert(response.status);
            $('#otp-bar').html(response.message);
            $('#hid_div').css('display','none');

            $('#no_data_found').css('display','none');
            $('#msg').css('display','none');
            $('#success_msg').css('display','none');
            $('#required_docs').css('display','none');
            $('#submit_doc').css('display','none');
            $('#td1').css('display','none');
            $('#td2').css('display','none');
            $('#td3').css('display','none');
            // check();

        } else { 
            $('#otp-bar').empty().html('OTP verified successfully');
            check();
        }
        }
    });
    }
    else
    {
    $('#mobile_msg').empty().html("<label style='color:red'>Please enter a mobile number</b></label>  ");
    }

}

function check(){    

    $('#hid_div').css('display','none');
    $('#no_data_found').css('display','none');
    $('#msg').css('display','none');
    $('#success_msg').css('display','none');
    $('#required_docs').css('display','none');
    $('#submit_doc').css('display','none');
    var reference_no = $('#reference_no').val();
    var doc_content='';
    var doc_contentt='';
    if (reference_no == '')
    {
        $('#hid_div').css('display','none');
        $('#no_data_found').css('display','none');
    }
    else{
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>Selfassesment/CheckStatus",
            dataType: "json",
            data: "reference_no="+reference_no,                     
            success: function(data){

                console.log(data);
                
                if(data.flag == 1){ //accept
                    // $('#tableid')
                    
                    $('#hid_div').css('display','');
                    $('#td1').html(data.reference_no);
                    $('#td2').html(data.applyed_by);
                    $('#td3').html("<span class='badge badge-success'>"+data.status+"</span>");
                    $('#msg').css('display','');
                    $('#msg').html("</span><br><h3 style='color:green'><b>Your Assessment Id is : </b>"+data.AssessmentKey+"</h3><br><h3 style='color:green'><b>Your Holding No:</b>"+data.HoldingNo+"</h3>");
                    // $('#msg').html("<tbody><tr><td>"+data.message+"</td><td>"+data.AssessmentKey+"</td><td>"+data.HoldingNo+"</td></tr></tbody>");
                }
                else if(data.flag == 3){ //pending
                    $('#hid_div').css('display','');
                    $('#submit_doc').css('display','');
                    $('#required_docs').css('display','');
                    $('#td1').html(data.reference_no);
                    $('#td2').html(data.applyed_by);
                    $('#td3').html("<span class='badge badge-warning'>"+data.status+"</span>");
                    $('#ass_key').val(data.AssessmentKey);
                    console.log(data.remarks);
                    if(data.remarks != null) {
                        
                        $('#msg').css('display','');
                        $('#msg').html("<span class='badge badge-warning' style='font-size:25px;'><b> Remarks:"+data.remarks+"</b></span>");
                    }
                    console.log(data.require_docs)
                    
                    
                    Object.keys(data.require_docs).forEach(key => {
                        
                        doc_content = '<div class="col-md-6">'+data.require_docs[key]+' : </div><div class="col-md-6">'+'<input type="file" name="'+key+'" required /></div><br>';
                        doc_contentt += doc_content;
                    });
                    console.log(doc_contentt);
                    
                    
                    
                    
                    $('#required_docs').html(doc_contentt);
                    $('#submit_doc').html('<input type="submit" value="&nbsp;Upload &nbsp;"class="btn btn-primary" ">');
                    
                    // else{
                        
                    //     $('#msg').css('display','');
                    //     $('#msg').html("<span class='badge badge-warning' style='font-size:25px;'><b>"+data.remarks+"</b></span>");
                    // }

                    // $('#msg').html("<span class='badge badge-warning' style='font-size:25px;'><b>"+data.message+"</b></span>");
                }
                else if(data.flag == 2){ //rejected
                    $('#hid_div').css('display','');
                    $('#td1').html(data.reference_no);
                    $('#td2').html(data.applyed_by);
                    $('#td3').html("<span class='badge badge-danger'>"+data.status+"</span>");
                }
                else if(data.flag == 'uploaded'){ //rejected
                    $('#hid_div').css('display','');
                    $('#td1').html(data.reference_no);
                    $('#td2').html(data.applyed_by);
                    $('#td3').html("<span class='badge badge-info'>Documents Re-uploaded | Under Process</span>");
                }
                else if (data.flag == 4) { //self
                    // console.log('asdasd');
                    $('#hid_div').css('display', '');
                    $('#td1').html(data.reference_no);
                    $('#td2').html(data.applyed_by);
                    $('#td3').html("<span class='badge badge-warning'>" + data.status + "</span>")
                }
                else {
                    $('#no_data_found').css('display','');
                    $('#no_data_found').html("<h4 style='color:red'>"+data.msg+"</h4>");
                }
            }
        });
    }   
}
</script>