
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
<div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
<div class="col-md-12 col-sm-12 col-xs-12">
<div class="panel panel-default">                            
<div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Bill Details</h4></div>
    <form name="" action="<?php echo base_url('QuickPay_Monthly_Controller/billdesk_payment'); ?>" method="post" target="_blank">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                        <input type="hidden" name="totalamount" class="checkbox" value="<?=$bill['totalamount']?>">
                        <input type="hidden" name="assessment_id" class="checkbox" value="<?=$bill['assessment_id']?>">
                        <input type="hidden" name="page_type" class="" value="1">
                        <input type="hidden" name="Quarter" class="" value="<?=$Quarter?>">
                            <table class="table table-striped table-bordered table-hover" >
                                <tr>
                                    <td class="col-md-6">Assessment Key:</td>
                                    <td class="col-md-6"><?=$bill['assessment_id']?></td>
                                </tr>

                                <tr>
                                    <td>BillNumber :</td>
                                    <td><?=$bill['bill_no']?></td>
                                </tr>

                                 <tr>
                                    <td>Q1BillAmount :</td>
                                    <td><?=$bill['Q1Amt']?></td>
                                </tr>

                                <tr>
                                    <td>Q2BillAmount:</td>
                                    <td><?=$bill['Q2Amt']?></td>
                                </tr>

                                <tr>
                                    <td>Q3BillAmount :</td>
                                    <td><?=$bill['Q3Amt']?></td>
                                </tr>

                                <tr>
                                    <td>Q4BillAmount :</td>
                                    <td><?=$bill['Q4Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q5BillAmount :</td>
                                    <td><?=$bill['Q5Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q6BillAmount :</td>
                                    <td><?=$bill['Q6Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q7BillAmount :</td>
                                    <td><?=$bill['Q7Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q8BillAmount :</td>
                                    <td><?=$bill['Q8Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q9BillAmount :</td>
                                    <td><?=$bill['Q9Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q10BillAmount :</td>
                                    <td><?=$bill['Q10Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q11BillAmount :</td>
                                    <td><?=$bill['Q11Amt']?></td>
                                </tr>
                                <tr>
                                    <td>Q12BillAmount :</td>
                                    <td><?=$bill['Q12Amt']?></td>
                                </tr>
                                
                                <tr>
                                    <td>ArrearAmount upto 2019-20 :</td>
                                    <td><?=$bill['arrearamount_2019']?></td>
                                </tr>
                                <tr>
                                    <td>PenaltyAmount upto 2019-20 :</td>
                                    <td><?=$bill['penaltyamount_2019']?></td>
                                </tr>
                                <tr>
                                    <td>ArrearAmount :</td>
                                    <td><?=$bill['arrearamount']?></td>
                                </tr>
                                <tr>
                                    <td>PenaltyAmount :</td>
                                    <td><?=$bill['penaltyamount']?></td>
                                </tr>
                                <tr>
                                    <td>TotalAmount :</td>
                                    <td><?=$bill['totalamount']?>.00</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row">
                            <div class="col-lg-12 MT12">
                                <input type="submit" value="Confirm" class="btn "  style="background-color: #2a75bb;">
                                <input type="button" value="Back" class="btn btn-default"onclick="javascript:history.go(-1)">
                            </div>  
                </div>
    </form>
</div>
</div>
</div>
</div>
              
<?php include 'footer.php' ?>
