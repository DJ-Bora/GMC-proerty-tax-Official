
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Payment Receipt / Acknowledgment for Property Tax Bill</h4></div>
					<form name="payBillsDefault" method="post" action="<?php echo base_url('QuickPayController/QuickPayBillDeskPayment'); ?>">
                        <input type="hidden" name="AssessmentKey" class="" value="<?=$AssessmentKey?>">
                        <input type="hidden" name="PRN" class="" value="<?=$PRN?>">
                        <input type="hidden" name="Status" class="" value="<?=$Status?>">
                        <input type="hidden" name="BillAmount" class="" value="<?=$BillAmount?>">
                            <div class="row">
                                <p>
                                    <?=$msg?>
                                </p>
                            <table class="table table-striped table-bordered table-hover" >
                                <tr>
                                    <td class="col-md-6">Assessment Key:</td>
                                    <td class="col-md-6"><?=$AssessmentKey?></td>
                                </tr>

                                 <tr>
                                    <td class="col-md-6">Payment Reference No. :</td>
                                    <td class="col-md-6"><?=$PRN?></td>
                                </tr>

                                <tr>
                                    <td>Status :</td>
                                    <td><?=$Status?></td>
                                </tr>

                                 <tr>
                                    <td>BillAmount :</td>
                                    <td><?=$BillAmount?></td>
                                </tr>
                            </table>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <input type="submit" value="Download Money Receipt" class="btn btn-danger">
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
