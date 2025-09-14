
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php'?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Selfassessment Acknowledgement for Property Tax: <?=wordwrap($Year , 4 , '-' ,true)?></h4>
                <div class="row" style="float: right;">
                    <a href="<?=base_url('Csc');?>"><input type="button" value="Back to csc home" class="btn btn-primary"></a>  
                </div>
					<form name="payBillsDefault" method="post" action="<?php echo base_url('Selfassesment/SelfAssessmentBillDeskPayment');?>" target="_blank">
                        <input type="hidden" name="Year" class="" value="<?=$Year?>">
                        <input type="hidden" name="OwnerName" class="" value="<?=$OwnerName?>">
                        <input type="hidden" name="FatherName" class="" value="<?=$FatherName?>">
                        <input type="hidden" name="reference_no" class="" value="<?=$reference_no?>">
                        <input type="hidden" name="Zone" class="" value="<?=$Zone?>"> 
                        <input type="hidden" name="YearOfConstruction" class="" value="<?=$YearOfConstruction?>"> 
                        <input type="hidden" name="PRN" class="" value="<?=$PRN?>"> 
                        <input type="hidden" name="Status" class="" value="<?=$Status?>">     
                        <input type="hidden" name="BillAmount" class="" value="<?=$BillAmount?>">
                        <input type="hidden" name="discount_amount" class="" value="<?=$couponinfo->discount_amount?>">
                        <input type="hidden" name="Orginal_amount" class="" value="<?=$couponinfo->Orginal_amount?>">
                        <input type="hidden" name="coupon_name" class="" value="<?=$couponinfo->coupon_name?>">

                            <div class="row">
                                <p>
                                    <?=$msg?>
                                </p>
                            <table class="table table-striped table-bordered table-hover" >
                                <!-- <tr>
                                    <td class="col-md-6">Reference No.</td>
                                    <td class="col-md-6"><?=$PRN?></td>
                                </tr> -->

                                 <tr>
                                    <td class="col-md-6">Owner Name :</td>
                                    <td class="col-md-6"><?=ucwords($OwnerName)?></td>
                                </tr>
                                 <tr>
                                    <td class="col-md-6">Father's/ Husband's/ Guardian Name :</td>
                                    <td class="col-md-6"><?=ucwords($FatherName)?></td>
                                </tr>
                                <tr>
                                   <td class="col-md-6">Assessment Reference No. :</td>
                                   <td class="col-md-6"><b><?=$reference_no?></b></td>
                               </tr>
                                 <tr>
                                    <td class="col-md-6">Zone :</td>
                                    <td class="col-md-6"><?=$Zone?></td>
                                </tr>
                                 <tr>
                                    <td class="col-md-6">Year Of Construction :</td>
                                    <td class="col-md-6"><?=$YearOfConstruction?></td>
                                </tr>
                                 <tr>
                                    <td class="col-md-6">Payment Reference No. :</td>
                                    <td class="col-md-6"><?=$PRN?></td>
                                </tr>

                                <!-- <tr>
                                    <td>Status :</td>
                                    <td><?=$Status?></td>
                                </tr> -->


                                <?php 
                                // print_r($couponinfo);exit;
                                if($couponinfo->discount_amount > 0){
                                    ?>

                                    <tr>
                                    <td>Arrear Amount :</td>
                                    <td>
                                        <?=$couponinfo->Orginal_amount?> <br>
                                        <?php 

                                        if($couponinfo->discount_amount>0){
                                          echo $couponinfo->discount_amount." OFF ".$couponinfo->coupon_name;
                                        }

                                        ?>
                                        
                                    </td>
                                </tr>

                               <?php }?>

                                

                                 <tr>
                                    <td>BillAmount :</td>
                                    <td><?=$BillAmount?></td>
                                </tr>
                            </table>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <input type="submit" value="Bill Generate" class="btn btn-danger">
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>