
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Online Bill Payment</h4></div>
					<form name="" method="post" action="<?php echo base_url('Re_AssessmentController/getOlddata'); ?>">
                        <div class="row">

                            <div class="col-md-4" style="padding-top: 33px;padding-bottom: 20px;">
                                <div class="form-group">
                                    <label>Assessment Id :</label>
                                    <input type="text" class="form-control"	name="assmt_id">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 MT20"style="padding-left: 29px;">
                            <input type="submit" value="&nbsp;Go &nbsp;"  onclick="" class="btn green" style="background-color: #2a75bb;">
                            <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include viewPath('footer');?>


