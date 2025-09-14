
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Mutation Acknowledgement for Property Tax: <?=wordwrap($Year , 4 , '-' ,true)?></h4></div>
					<form name="payBillsDefault" method="post" action="<?php echo base_url('Mutation_Controller/mutationBillDeskPayment'); ?>" target="_blank">
                        <input type="hidden" name="Year" class="" value="<?=$Year?>">
                        <input type="hidden" name="OwnerName" class="" value="<?=$ownername?>">
                        <input type="hidden" name="FatherName" class="" value="<?=$guardname?>">
                        <input type="hidden" name="AssessmentKey" class="" value="<?=$AssessmentKey?>">
                        <input type="hidden" name="total_yrtax" class="" value="<?=$total_yrtax?>">
                        <input type="hidden" name="BillAmount" class="" value="<?=$BillAmount?>">
                        <input type="hidden" name="stamp_duty_duration" class="" value="<?=$stamp_duty_duration?>">
                        <input type="hidden" name="PRN" class="" value="<?=$PRN?>">
                        <input type="hidden" name="Status" class="" value="<?=$Status?>">
                        <input type="hidden" name="Year" class="" value="<?=$Year?>">
                        <div class="row">
                            <p>
                                <?=$msg?>
                            </p>
                            <table class="table table-striped table-bordered table-hover" >
                                <tr>
                                    <td class="col-md-6">Owner Name :</td>
                                    <td class="col-md-6"><?=ucwords($ownername)?></td>
                                </tr>
                                <tr>
                                    <td class="col-md-6">Father's/ Husband's/ Guardian Name :</td>
                                    <td class="col-md-6"><?=ucwords($guardname)?></td>
                                </tr>
                                <tr>
                                    <td class="col-md-6">Assessment Id :</td>
                                    <td class="col-md-6"><?=$AssessmentKey?></td>
                                </tr>
                                <tr>
                                    <td>Yearly tax :</td>
                                    <td><?=$total_yrtax?></td>
                                </tr>
                                <tr>
                                    <td>FinancialYear :</td>
                                    <td><?=$Year?></td>
                                </tr>
                                <!-- <tr>
                                    <td>PRN :</td>
                                    <td><?=$PRN?></td>
                                </tr>
                                <tr>
                                    <td>Status :</td>
                                    <td><?=$Status?></td>
                                </tr> -->
                                <?php if($stamp_duty_duration != 0)
                                {
                                    ?>
                                <tr>
                                    
                                    <td>PRN :</td>
                                    <td><?=$PRN?></td>
                                </tr>
                                <tr>
                                    <td>Status :</td>
                                    <td><?=$Status?></td>
                                </tr>
                                <tr>
                                    <td>BillAmount :</td>
                                    <td><?=$BillAmount?></td>
                                </tr>
                                <?php
                                }
                                ?>
                            </table>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <input type="submit" value="Print" class="btn btn-danger">
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include viewPath('footer'); ?>
