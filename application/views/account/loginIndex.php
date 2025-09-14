<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'includes/header.php' ?>
<style>
	.hide{
		/* list-style-type: none; */
		list-style-type: "➼";
		padding-left: 20px;
		color: #fe4747;
		/* margin-left: 10px; */
	}
	li{
		padding: 5px;
	}
</style>

<div class="container">

    <div class="row">
		<div class="col-md-6 offset-md-3 col-sm-4 grybg" style="padding: 20px;background-color: #ffffff;border-left: 2px solid #747474; border-radius: 10px;" >
			
			<!-- <input type="text" id="noUser" value="<?= $noUser?>"> -->
			<!-- <?php echo form_open('/login/check', ['method' => 'POST', 'autocomplete' => 'off']); ?>  -->
				<p class="login-box-msg"><?php echo lang('sign_in_session') ?></p>
				<?php if(isset($message)): ?>
					<div class="alert alert-<?php echo $message_type ?>">
						<p><?php echo $message ?></p>
					</div>
				<?php endif; ?>

				<?php if(!empty($this->session->flashdata('message'))): ?>
					<div class="alert alert-<?php echo $this->session->flashdata('message_type'); ?>">
						<p><?php echo $this->session->flashdata('message') ?></p>
					</div>
				<?php endif; ?>
				<div class="form-group MT20 ">
					<input class="form-control" placeholder="12-04-2016" required="" disabled value="<?php
					// Set the new timezone
					date_default_timezone_set('Asia/Kolkata');
					$date = date('d-m-y');
					echo $date;
					?>">
				</div>
				
				<div class="input-group mb-3">
					<input type="text" name="username" id="username" required class="form-control" placeholder="<?php echo lang('username_or_email') ?>" value="<?php echo post('username') ?>" autofocus>
					<div class="input-group-append">
						<div class="input-group-text">
						<span class="fas fa-user"></span>
					</div>
				</div>
				<?php echo form_error('username', '<span style="display:block" class="error invalid-feedback">', '</span>'); ?>
				</div>
				<div class="input-group mb-3">
					<input type="password" name="password" id="password" required class="form-control" placeholder="<?php echo lang('user_password') ?>">
					<div class="input-group-append">
						<div class="input-group-text">
							<span class="fas fa-lock"></span>
						</div>
					</div>
					<?php echo form_error('password', '<span style="display:block" class="error invalid-feedback">', '</span>'); ?>
				</div>
				<div class="input-group">
					<button type="submit" onclick="send_otp();"class="btn btn-md col-md-6 offset-md-3" id='linkButton' onkeypress="" style="background-color: #2c284b;color: #ffff; ">SIGN IN</button>
				</div>
			<!-- <?php echo form_close(); ?> -->
			<!-- model -->

			<div class="modal fade" id="otp_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLongTitle">OTP Verification</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							</button>
						</div>
						<div class="modal-body">
							<div id="otp_div" style="display: ' ';">
								<div class="input-group mb-3">
									<input type="number" name="password_otp" id="password_otp" required class="form-control" placeholder="OTP">
								</div>
								<span id="otp-bar" class="text-success"></span>
							</div>
							<span id="msg" class="text-danger"></span>
							<input type="hidden" name="url_role" id="url_role" required class="form-control"  value="0">
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary" onclick="verifyOTP();" id='verify_hide'>Verify</button>
						</div>
					</div>
				</div>
			</div>
			<!-- model -->

		</div>
	</div>


	
</div>


<?php include 'includes/footer.php' ?>

<script type="text/javascript">

// function verifyUserFirst(){
	
// }

// $( document ).ready(function() {
//     console.log( "ready!" );
// 	var noUser = $('#noUser').val();
// 	console.log(noUser);
// });

function send_otp()
{
    var username = $('#username').val();
    var password = $('#password').val();
    
    // $('#otp_div').css('display','');
    
    if(username !='' && password != ''){
		$.ajax({
			type: "POST",
            url: "<?php echo base_url();?>Login/get_otp",
            dataType: "json",
            // data: "username="+username,                     
            data: {username: username, password: password},                     
            success: function(response){
				console.log(response);
				if(response.status == false)
				{

					$("#otp_div").css("display", "none");
					$("#verify_hide").css("display", "none");
					$('#msg').empty().html(response.message);
					$('#otp_model').modal('show');
					$('#url_role').val(response.role);
					
				}
				if(response.status == true)
				{
					$('#url_role').val(response.role);
					$("#otp_div").css("display", "");
					$("#verify_hide").css("display", "");
					$('#msg').empty();
					$('#otp_model').modal('show');
				}
			}
        });
    }
}
function verifyOTP()
{
	var otp = $('#password_otp').val();
	var username = $('#username').val();
	var password = $('#password').val();
	var role = $('#url_role').val();
	
	if(username!='' && password!='')
	{
		$.ajax({
			type: 'POST',
			url:"<?php echo base_url(); ?>Login/verify_otp",
			dataType:'JSON',
			data: { otp:otp },
			success: function (response) 
			{
				console.log(response.status);
				if(response.status == true)
				{
					$('#otp-bar').empty().html('OTP verified successfully');
					$.ajax({
						type: 'POST',
						url:"<?php echo base_url(); ?>Login/check",
						dataType:'JSON',
						data: { username:username, password:password },
						success: function (response) 
						{
							if(response.status == true)
							{
								// console.log(response.role);
								if(role == 5){
									window.location.href = "<?php echo base_url();?>AssessementController";
								}
								else if (role == 8){
									window.location.href = "<?php echo base_url();?>Selfassesment/selfAssesmentList";
									
								}
								else if (role == 6){
									window.location.href = "<?php echo base_url();?>AdminReportsController/assessementsReports";
								}
								
								else if (role == 20){
									window.location.href = "<?php echo base_url();?>Refund_Request_Controller/accounts";
								}
								else if (role == 21){
									window.location.href = "<?php echo base_url();?>Refund_Request_Controller/jc_list";
								}
							}
						}
					});
				}
				else
				{
					$('#otp-bar').html(response.message);
				}
			}
		});
	}

}
</script>

