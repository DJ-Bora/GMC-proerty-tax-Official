
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Payment Receipt / Acknowledgment for Property Tax Bill of the Financial Year: <?=wordwrap($Year , 4 , '-' ,true)?></h4></div>
                <form name="" action="<?php echo base_url('QuickPayController/QuickPayBillDeskPayment'); ?>" method="post" target="_blank">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                        <input type="hidden" name="ReceiptNo" class="" value="<?=$ReceiptNo?>">
                        <input type="hidden" name="OwnerName" class="" value="<?=$OwnerName?>">
                        <input type="hidden" name="AssessmentKey" class="" value="<?=$AssessmentKey?>">
                        <input type="hidden" name="HoldingNo" class="" value="<?=$HoldingNo?>">
                        <input type="hidden" name="bill_no" class="" value="<?=$bill_no?>">
                        <input type="hidden" name="arrearamount" class="" value="<?=$arrearamount?>">
                        <input type="hidden" name="penaltyamount" class="" value="<?=$penaltyamount?>">
                        <!-- penalty 201920-->
                        <input type="hidden" name="arrearamount_201920" class="" value="<?=$arrearamount_201920?>">
                        <input type="hidden" name="penaltyamount_201920" class="" value="<?=$penaltyamount_201920?>">

                        <input type="hidden" name="BillAmount" class="" value="<?=$BillAmount?>">
                        <input type="hidden" name="PaymentMode" class="" value="<?=$PaymentMode?>">
                        <input type="hidden" name="booklet_no" class="" value="<?=$booklet_no?>">
                        <input type="hidden" name="receipt_no" class="" value="<?=$receipt_no?>">
                        <input type="hidden" name="Quarter" class="" value="<?=$Quarter?>">
                        <input type="hidden" name="Year" class="" value="<?=$Year?>">
                        <input type="hidden" name="dateofpayment" class="" value="<?=$dateofpayment?>">

                        <input type="hidden" name="discount_amount" class="" value="<?=$discount_amount?>">
                        <input type="hidden" name="coupon_scheme" class="" value="<?=$coupon_scheme?>">


                        <table class="table table-striped table-bordered table-hover" >
                                <tr>
                                    <td class="col-md-6">Owner Name:</td>
                                    <td class="col-md-6"><?=$OwnerName?></td>
                                </tr>
                                <tr>
                                    <td class="col-md-6">Holding No:</td>
                                    <td class="col-md-6"><?=$HoldingNo?></td>
                                </tr>
                                <tr>
                                    <td class="col-md-6">Assessment Id:</td>
                                    <td class="col-md-6"><?=$AssessmentKey?></td>
                                </tr>

                                <tr>
                                    <td>Bill No :</td>
                                    <td><?=$bill_no?></td>
                                </tr>
                                <?php
                                if($Quarter == 7)
                                {
                                    ?>
                                    <tr>
                                    <td>Arrear Amount Upto 2019-20:</td>
                                    <td>
                                        <?=$arrearamount_201920?>
                                    </td>
                                    <tr>
                                    <td>Arrear Penalty Upto 2019-20:</td>
                                    <td><?=$penaltyamount_201920?></td>
                                </tr>
                                <?php
                                }
                                else{
                                    ?>
                                    <tr>
                                    <td>Arrear Amount Due :</td>
                                    <td>
                                        <?=$arrearamount?><br>
                                        <?php 

                                        if($discount_amount>0){
                                          echo $discount_amount." OFF ".$coupon_scheme;
                                        }

                                        ?>
                                        

                                    </td>
                                </tr>
                                
                                <tr>
                                    <td>Arrear Penalty Amount Due:</td>
                                    <td><?=$penaltyamount?></td>
                                </tr>
                                    <?php
                                }
                                ?>
                                 
                                
                                <tr>
                                    <td>Total Amount Paid :</td>
                                    <td><?=$BillAmount?></td>
                                </tr>
                                <tr>
                                    <td>PaymentMode :</td>
                                    <td><?=$PaymentMode?></td>
                                </tr>
                                <tr>
                                    <td>Date of Payment :</td>
                                    <td><?=$dateofpayment?></td>
                                </tr>
                                <tr>
                                    <td>Paid upto :</td>
                                    <td>
                                        <?php
                                        if($Quarter == 7)
                                        {
                                            echo "Paid Arrear Upto 2019-20";
                                        }
                                        else if($Quarter ==6)
                                        {
                                            echo "Paid Arrear Upto Last Year";
                                        }
                                        else
                                        {
                                            echo "Q".$Quarter;
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                            <div class="col-lg-12 text-center MT12">
                                <input type="submit" value="Money Recipt" class="btn btn-danger">
                            </div>  
                </div>
            </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
