
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
		<!-- <div class="row">
			<div class="col-md-12">
				<p class="text-center MT10" style="padding-top: 8px;">
					<img src="<?php echo base_url(); ?>assets/img/Gmc_logo.png" />
				<h3 class="text-center" style="color: #fff;">Guwahati Municipal
					Corporation</h3>
			</div>
        </div> -->
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Registration Form</h4></div>
					<form name="" action="" method="post">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><font color="green" face="Verdana" size="2">&nbsp;&nbsp;&nbsp;&nbsp;(Please Enter Holding No and Zone is mandatory for the Registration)</font></label> 
                                        </div>
                                    </div>
                                </div>
                                <h6 class="form-section" style="color: #2a75bb;border-bottom: 3px dashed rgb(94 94 94);"><strong>HOLDING DETAILS </strong></h6>
                                <div class="row">
									<div class="form-group col-lg-4">
										<label>Holding Number :</label> 
                                           <input type="text" name="holdingno" class="form-control"  maxlength="16" value=""/>
									</div>
								</div>

								<div class="row">
                                    <div class="form-group col-lg-4">
                                        <label class="" id="label1">Zone :</label>
                                        <select  name="zone" id="zone" class=" form-control col-sm-12 ms-12" >
                                        <option value="" >SELECT</option>
                                            <?php 
                                            foreach($zone as $row)
                                            { 
                                                echo '<option value="'. $row->ZoneId.'">'. $row->Name.'</option>';
                                            }
                                            ?> 
                                        </select>
                                    </div>
                                </div>
								<div class="row">
                                    <div class="form-group col-lg-4">
                                        <label class="" id="label1">Owner Name :</label>
                                        <select  name="ownername" id="ownername" class=" form-control col-sm-12 ms-12" >
                                        <option value="" >SELECT</option>
                                            <!-- <?php 
                                            foreach($zone as $row)
                                            { 
                                                echo '<option value="'. $row->ZoneId.'">'. $row->Name.'</option>';
                                            }
                                            ?>  -->
                                        </select>
                                    </div>
                                </div>
								</div>
                                <h6 class="form-section" style="color: #2a75bb;border-bottom: 3px dashed rgb(94 94 94);"><strong>CONTACT DETAILS </strong></h6>
                                <div class="row">
									<div class="form-group col-lg-4">
										<label>Mobile No :</label> 
                                           <input type="text" name="mobileno" class="form-control"  maxlength="16" value=""/>
									</div>
								</div>
                                <div class="row">
									<div class="form-group col-lg-4">
										<label>Alternative Mobile NO (if any) :</label> 
                                           <input type="text" name="altmobileno" class="form-control"  maxlength="16" value=""/>
									</div>
								</div>
                                <div class="row">
									<div class="form-group col-lg-4">
										<label>Email ID :</label> 
                                           <input type="text" name="email" class="form-control"  maxlength="16" value=""/>
									</div>
								</div>
                                <div class="row">
									<div class="form-group col-lg-4">
										<label>Confirm Email ID :</label> 
                                           <input type="text" name="altemail" class="form-control"  maxlength="16" value=""/>
									</div>
								</div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><font color="green" face="Verdana" size="2">&nbsp;&nbsp;&nbsp;&nbsp;(Please Enter Your Email ID to get Your Login Details  for Online Access Else Contact GMC for Login Details)</font></label> 
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                     <div class="col-lg-12 MT12">
                                         <input type="button" value="Register" class="btn "  onclick="fnSubmitForm()" style="background-color: #2a75bb;">
                                         <input type="reset" value="Reset" class="btn btn-default" >
                                         <input type="button" value="Back" class="btn btn-default"onclick="javascript:history.go(-1)">
                                     </div>  
                                 </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
