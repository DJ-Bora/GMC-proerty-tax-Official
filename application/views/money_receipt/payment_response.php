
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header') ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Payment Receipt / Acknowledgment for Property Tax Bill of the Financial Year: <?=wordwrap($Year , 4 , '-' ,true)?></h4></div>
                            <?php   
                            foreach($rcpt_data as $data)
                            {
                                
                                ?>
                <form name="" action="<?php echo base_url('QuickPayController/QuickPayBillDeskPayment'); ?>" method="post" target="_blank">
                    <div class="row">
                        <div class="col-md-12">
                            
                        <div class="form-group">
                        <input type="hidden" name="ReceiptNo" class="" value="<?=$data['ReceiptNo']?>">
                        <input type="hidden" name="OwnerName" class="" value="<?=$data['OwnerName']?>">
                        <input type="hidden" name="AssessmentKey" class="" value="<?=$data['AssessmentKey']?>">
                        <input type="hidden" name="HoldingNo" class="" value="<?=$data['HoldingNo']?>">
                        <input type="hidden" name="bill_no" class="" value="<?=$data['bill_no']?>">
                        <input type="hidden" name="arrearamount" class="" value="<?=$data['arrearamount']?>">
                        <input type="hidden" name="penaltyamount" class="" value="<?=$data['penaltyamount']?>">
                        <!-- penalty 201920-->
                        <input type="hidden" name="arrearamount_201920" class="" value="<?=$data['arrearamount_201920']?>">
                        <input type="hidden" name="penaltyamount_201920" class="" value="<?=$data['penaltyamount_201920']?>">

                        <input type="hidden" name="BillAmount" class="" value="<?=$data['BillAmount']?>">
                        <input type="hidden" name="PaymentMode" class="" value="<?=$data['PaymentMode']?>">
                        <input type="hidden" name="booklet_no" class="" value="<?=$data['booklet_no']?>">
                        <input type="hidden" name="receipt_no" class="" value="<?=$data['receipt_no']?>">
                        <input type="hidden" name="Quarter" class="" value="<?=$data['Quarter']?>">
                        <input type="hidden" name="Year" class="" value="<?=$data['Year']?>">
                        <input type="hidden" name="dateofpayment" class="" value="<?=$data['dateofpayment']?>">

                        <input type="hidden" name="discount_amount" class="" value="<?=$data['discount_amount']?>">
                        <input type="hidden" name="coupon_scheme" class="" value="<?=$data['coupon_scheme']?>">


                        <div class="row">
                            <div class="form-group col-lg-3">
                                <label class=" form-control-label">Owner Name</label>
                                <input type="text" name="ownername" id="ownername" value="<?=$data['OwnerName']?>"
                                    class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-3">
                                <label class=" form-control-label">Assessment Id:</label>
                                <input type="text" name="ownername" id="ownername" value="<?=$data['AssessmentKey']?>"
                                    class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-3">
                                <label class=" form-control-label">Bill Number</label>
                                <input type="text" name="ownername" id="ownername" value="<?=$data['bill_no']?>"
                                    class="form-control" readonly>
                            </div>
                            <div class="form-group col-lg-3">
                                <label class=" form-control-label">Bill Amount</label>
                                <input type="text" name="ownername" id="ownername" value="<?=$data['BillAmount']?>"
                                    class="form-control" readonly>
                            </div>
                        </div>

                        </div>
                    </div>
                </div>
                <!-- <br> -->
                <div class="row">
                            <div class="col-lg-12 text-center MT12">
                                <input type="submit" value="Download Recipt" class="btn btn-danger">
                            </div>  
                </div>
            </form>
            <br>
                <?php
                            } 
                        ?>
                </div>
            </div>
        </div>
        </div>

                              
<?php include viewPath('footer') ?>
