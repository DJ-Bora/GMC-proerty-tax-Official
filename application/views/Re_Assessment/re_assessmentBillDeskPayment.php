<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<div class="container">
<div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
<div class="col-md-12 col-sm-12 col-xs-12">
<div class="panel panel-default">                            
<div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Bill Details</h4></div>
    <form name="" action="<?php echo base_url('Re_AssessmentController/billdesk_payment'); ?>" method="post">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <input type="hidden" name="Old_AssessmentKey" class="" value="<?=$Old_AssessmentKey?>">
                            <input type="hidden" name="assessment_id" class="" value="<?=$AssessmentKey?>">
                            <input type="hidden" name="totalamount" class="" value="<?=$totalAT?>">
                            <input type="hidden" name="page_type" class="" value="2">
                            <input type="hidden" name="reference_no" class="" value="<?=$reference_no?>">
                            <table class="table table-striped table-bordered table-hover" >
                                <tr>
                                    <td>Q1Bill Amount :</td>
                                    <td><?=$totalQT+$urbantax?>.00</td>
                                </tr>

                                <tr>
                                    <td>Q2Bill Amount:</td>
                                    <td><?=$totalQT?></td>
                                </tr>

                                <tr>
                                    <td>Q3Bill Amount :</td>
                                    <td><?=$totalQT?></td>
                                </tr>

                                <tr>
                                    <td>Q4Bill Amount :</td>
                                    <td><?=$totalQT?></td>
                                </tr>
                                <tr>
                                    <td>Old Holdind Pending Tax Amount :</td>
                                    <td><?=$old_amount?>.00</td>
                                </tr>
                                <tr>
                                    <td>Old Arrear Amount :</td>
                                    <td><?=$old_arrear_amount?>.00</td>
                                </tr>
                                <tr>
                                    <td>Penalty Amount :</td>
                                    <td><?=$penaltylasttwoyear?>.00</td>
                                </tr>
                                <tr>
                                    <td>Total Amount :</td>
                                    <td><?=$totalAT?>.00</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row">
                            <div class="col-lg-12 MT12">
                                <input type="submit" value="Confirm" class="btn "  style="background-color: #2a75bb; color: white;">
                                <input type="button" value="Back" class="btn btn-default"onclick="javascript:history.go(-1)">
                            </div>  
                </div>
    </form>
</div>
</div>
</div>
</div>
              
<?php include viewPath('footer');?>
