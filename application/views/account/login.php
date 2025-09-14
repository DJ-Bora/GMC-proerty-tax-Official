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
	.lihide{
		list-style: none;
	}
</style>

<div class="container">

	<div class="row">
		<div class="col-lg-8 col-sm-8 cen-box" style="padding: 12px;background-color: #ffffff; border-radius: 10px 0px 0px 0px;">
				<img src="<?php echo STYLE_URL; ?>assets/img/ptax_gb.jpg" style="width: 100%; height: 20rem; border-radius: 7px;"/>
		</div>
		<div class="col-lg-4 col-sm-4 grybg" style="padding: 12px;background-color: #ffffff;border-left: 2px solid #747474; border-radius: 0px 10px 0px 0px;" >
			
			<ul class="col-lg-12 lihide">
				<li><a class="btn btn-primary col-lg-12" href="<?php echo url('Selfassesment') ?>" target="_self">Click Here to generate your Holding No.</a></li>
				<li><a class="btn btn-primary col-lg-12" href="<?php echo url('Search_Holding_no') ?>" target="_self">Click Here to search your Holding Number</a></li>
				<!-- <li><a class="btn btn-primary col-lg-12" href="#" target="_self">Click here to pay your Property Tax</a></li> -->
				<li><a class="btn btn-primary col-lg-12" href="<?php echo url('QuickPayController/index') ?>" target="_self">Click here to pay your Property Tax</a></li>
				<li><a class="btn btn-primary col-lg-12" href="<?php echo url('Selfassesment/CheckApplicationStatus') ?>" target="_self">Click here to see your Application Status</a></li>
				<li><a class="btn btn-primary col-lg-12" href="https://www.apdcl.org/website/HoldingNoUpdate" target="_blank">Click here to link to your APDCL consumer no.</a></li>
				<li><a class="btn btn-primary col-lg-12" href="<?php echo url('Search_Holding_no/old_holding') ?>" target="_self">Search By Old Holding Number</a></li>
			</ul>
		<h5>&nbsp;&nbsp;Officers Login<a href="<?=base_url('')?>Login/Inhouse" type="submit" class="btn btn-sm float-right" style="background-color: #2c284b;color: #ffff;">SIGN IN</a></h5>
		</div>
	</div>

    <div class="row">
					<div class="col-lg-12 col-sm-12" style="padding: 19px;background-color: #ffffff;border-top: 2px solid #747474;">
						<h5 class="">USEFUL LINKS</h5>
						<div class="row ">
							<ul class="list-item col-lg-4 hide" style="display:none;">
								

								<!-- <li><a href="<?php echo url('Selfassesment') ?>" target="_self">Self Assessment</a></li> -->

								<!-- <li><a href="<?php echo url('Selfassesment/selfAssesmentListPublic') ?>" target="_self">Self Assessment
										List</a></li> -->
								<!-- <li><a href="<?php echo url('Selfassesment/CheckApplicationStatus') ?>" target="_self">Check Application Status</a></li> -->
								<!-- <li><a href="<?php echo url('Search_Holding_no') ?>" target="_self">Search Your Holding No</a></li> -->
							</ul>
							
							<ul class="list-item col-lg-4 hide">
								<!-- <li>
									<b><a href="<?=base_url('')?>QuickPayController/index"><font color="red">Quick Pay Click Here</font></a></b>
								</li> -->
									<li><a href="<?php echo base_url('Re_AssessmentController');?>" target="_self">Re_Assessment</a></li>
									<li><a href="<?php echo base_url('Mutation_Controller');?>" target="_self">Mutaion</a></li>
								</ul>
								<ul class="list-item col-lg-4 hide">
								<li><a href="<?php echo base_url('Selfassesment/tc');?>" target="_self">TERMS & CONDITIONS</a></li>
							<li><a href="" target="_self">Contact us</a></li>
							</ul>
						</div>
					</div>
				<!-- </div> -->
    </div>
	<div class="row">
					<div class="col-lg-12 col-sm-12" style="padding: 19px;background-color: #ffffff;border-top: 2px solid #747474;border-radius: 0px 0px 10px 10px;">
						<h5 class="">Downloads</h5>
						<div class="row ">
							<ul class="list-item col-lg-4 hide">
								

								<li><a href="" target="_self">Guidelines for self Assessment 
										</a></li>
											<li><a href="#" target="_self">
								GMC Zones / Wards Map</a></li>

							<!-- 	<li><a href="<?php echo url('Selfassesment/selfAssesmentListPublic') ?>" target="_self">
								GMC Zones / Wards Map</a></li> -->
							</ul>
							
							<ul class="list-item col-lg-4 hide">
								<li><a
										href="">
											User Manual for Online Payment
									</a></li>
									<li><a href="" target="_self">User Manual for Quick Payment</a></li>
							</ul>
							<ul class="list-item col-lg-4 hide">
							<li><a href="" target="_self">Defaulter User List </a></li>
							</ul>
						</div>
					</div>	
    </div>
	<!-- model -->
    <!-- <input type="button" name="raise_querry" hidden class="btn btn-warning form-control" id="declaration" value="Declaration" data-toggle="modal" data-target="#modal_declaration"> -->

	<div class="modal  fade" id="modal_declaration" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title text-danger"></h4>
			  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			  </button>
            </div>

            <!-- <form method="post" id="obj_form" name="obj_form" action="<?php echo base_url('Selfassesment');?>" class="comment_form"  enctype="multipart/form-data" > -->

              <div class="modal-body">
                <div class="row">
                    <div class="form-group col-lg-12">
						<img src="<?php echo STYLE_URL; ?>assets/img/discount.jpg" style="width: 100%; height: 20rem; border-radius: 7px;"/>
                    </div>
                </div>
              </div>
            <!-- </form> -->
          </div>
        </div>
      </div>
      <!-- model -->
</div>


<?php include 'includes/footer.php' ?>

<script>
	$(document).ready(function(){

	$("#declaration").trigger('click');
		
	});
</script>


<script type="text/javascript">
	
	function submitenter(e) {
			var keycode;
			if (window.event)
				keycode = window.event.keyCode;
			else if (e)
				keycode = e.which;
			else
				return true;

			if (keycode == 13) {
				chkvalidate();
				return false;
			} else
				return true;
		}

		function chkvalidate() {
			var get_user = document.frmL1.userid.value;
			var get_passwd = document.frmL1.passwd.value;
			

			$('#msg').hide();

			if (get_user == '') {
				alert('Data of USER ID cannot be blank.\nEnter your User ID provided by the Admin.');
				document.frmL1.userid.focus();
				return (false);
			}

			if (get_passwd == '') {
				alert('Data of PASSWORD cannot be blank.\nEnter your Password provided by the Admin.');
				document.frmL1.passwd.focus;
				return (false);
			} else {
				document.frmL1.passwd.value = 'qwerty' + get_passwd;
			}
			$('#msg').show();
			document.frmL1.action = "/GMCPortal/LoginServlet";
			document.frmL1.submit();
			$.blockUI();
		}
		//added to download the files-ranjith
		function fndownload1() {
			// var file1="C:/Downloads/Application_Form_For_Self_Assessment_Sheet.pdf";                  
			var file1 = "/Application_Form_For_Self_Assessment_Sheet.pdf";
			//alert(file1);
			document.frmL.action = "/GMCPortal/jsp/downloadFiles/SelectAllUploadFile.jsp?filename="
					+ file1;
			document.frmL.submit();
		}
		function fndownload2() {//alert("hi--11");
			//  var file2="C:/Downloads/Guidelines_For_Self_Assessment.pdf" ;        
			var file2 = "/Guidelines_For_Self_Assessment.pdf";
			//alert("hi--");
			document.frmL.action = "/GMCPortal/jsp/downloadFiles/SelectAllUploadFile.jsp?filename="
					+ file2;
			document.frmL.submit();
		}
		function fnonline() {

			alert('Please login to access this feature')
		}

		function fndownload(flName) {
			document.frmL.action = "/GMCPortal/jsp/downloadFiles/SelectAllUploadFile.jsp?filename="
					+ flName;
			document.frmL.submit();
		}

		function popup(pdfname) {
			window.open('/GMCPortal/jsp/Notices.jsp?pname=' + pdfname,
					'height=500', 'width=500', 'scrollbars=yes');

		}

		function assesmentKeyValidate() {
			//alert('hi');
			var oldassessmentKey = document.frmL.oldAssessmentNo.value;
			var assessmentKey = document.frmL.AssessmentNo.value;
			if (oldassessmentKey == '') {
				if (assessmentKey == '') {
					alert(' Assessment key  cannot be blank.');
					// 				document.assementKey.AssessmentNo.focus();
					return (false);
				} else {
					window.open("/ptax/AssessementController/AssessementKeyDetails?As_key="
							+ assessmentKey);
				}

			} else {
				document.frmL.action = "/ptax/AssessementController/AssessementKeyDetails";
				document.frmL.submit();
			}

		}
		function blink1() {
			var f1 = document.getElementById('paymentTax');
			setInterval(function() {
				f1.style.display = (f1.style.display == 'none' ? '' : 'none');
			}, 1300);
		}
</script>

