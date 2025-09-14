
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<div class="container">
    <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Re-Assessment Details</h4></div>

                <form method="post"  action="<?php echo base_url('Re_AssessmentController/ReAssessmentPayment');?>" class="comment_form" enctype="multipart/form-data">
                    <div class="row">
                        <div class="form-group col-lg-12">
                            <label class=" form-control-label" ></label>
                        </div>   
                    </div>

                    <div class="row">
                        <div class="form-group col-lg-12">
                            <label class=" form-control-label" style="color:green;"><h3><?=$msg?></h3> </label>
                        </div>

                        <div class="form-group col-lg-12">
                            <span class="badge badge-danger">Please do the payment to generate your New Assessment ID</span>
                            <input type="hidden" name="Old_AssessmentKey" value='<?=$post_data['Old_AssessmentKey']?>'>
                            <input type="hidden" name="AssessmentKey" value='<?=$post_data['AssessmentKey']?>'>
                            <input type="hidden" name="totalquarterlytax" value='<?=$post_data['totalquarterlytax']?>'>
                            <input type="hidden" name="urbantax" value='<?=$post_data['urbantax']?>'>
                            <input type="hidden" name="previouspanalty" value='<?=$post_data['previouspanalty']?>'>
                            <input type="hidden" name="penalty" value='<?=$post_data['penalty']?>'>
                            <input type="hidden" name="previouspanalty201920" value='<?=$post_data['previouspanalty201920']?>'>
                            <input type="hidden" name="penalty201920" value='<?=$post_data['penalty201920']?>'>
                            <input type="hidden" name="old_amount" value='<?=$post_data['old_amount']?>'>
                            <input type="hidden" name="old_arrear_amount" value='<?=$post_data['old_arrear_amount']?>'>
                        </div>                 
                    </div>
                    <div class="col-lg-6 text-right">
                        <!-- <input type="button" class="btn btn-danger" value="Bill Generate"> -->
                        <!-- <input type="button" class="btn btn-default" onclick="javascript:history.go(-4)" value="Back To Home page"> -->
                        <input type="submit" class="btn btn-primary" onclick="" value="PAY NOW">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

                              
<?php include viewPath('footer');?>




