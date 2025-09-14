<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Operator Bill Payment</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Operator Bill Payment</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<section class="content">
<div class="row">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Bill Details</h3>
        </div>
        <div class="card-body card-block">
        <form name="" action="<?php echo base_url('OperatorPaymentController/Operator_Payment_slip'); ?>" method="post" target="_blank">
                <div class="row">
                    <div class="col-md-6">
                        <label for="receiptNo" >Receipt Number : <?=$ReceiptNo?></label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                        <input type="hidden" name="ReceiptNo" class="" value="<?=$ReceiptNo?>">
                        <input type="hidden" name="OwnerName" class="" value="<?=$OwnerName?>">
                        <input type="hidden" name="AssessmentKey" class="" value="<?=$AssessmentKey?>">
                        <input type="hidden" name="holding_no" class="" value="<?=$holding_no?>">
                        <input type="hidden" name="bill_no" class="" value="<?=$bill_no?>">
                        <input type="hidden" name="arrearamount" class="" value="<?=$arrearamount?>">
                        <input type="hidden" name="penaltyamount" class="" value="<?=$penaltyamount?>">
                        <input type="hidden" name="BillAmount" class="" value="<?=$BillAmount?>">
                        <input type="hidden" name="PaymentMode" class="" value="<?=$PaymentMode?>">
                        <input type="hidden" name="booklet_no" class="" value="<?=$booklet_no?>">
                        <input type="hidden" name="receipt_no" class="" value="<?=$receipt_no?>">
                        <input type="hidden" name="Quarter" class="" value="<?=$Quarter?>">
                        <table class="table table-striped table-bordered table-hover" >
                            <tr>
                                    <td class="col-md-6">Owner Name:</td>
                                    <td class="col-md-6"><?=$OwnerName?></td>
                                </tr>
                                <tr>
                                    <td class="col-md-6">Holding No:</td>
                                    <td class="col-md-6"><?=$holding_no?></td>
                                </tr>
                                <tr>
                                    <td class="col-md-6">Assessment Id:</td>
                                    <td class="col-md-6"><?=$AssessmentKey?></td>
                                </tr>

                                <tr>
                                    <td>Bill No :</td>
                                    <td><?=$bill_no?></td>
                                </tr>

                                 <tr>
                                    <td>Arrear Amount Due :</td>
                                    <td><?=$arrearamount?></td>
                                </tr>

                                <tr>
                                    <td>Arrear Penalty Amount Due:</td>
                                    <td><?=$penaltyamount?></td>
                                </tr>
                                <tr>
                                    <td>Total Amount Paid :</td>
                                    <td><?=$BillAmount?>.00</td>
                                </tr>
                                <tr>
                                    <td>PaymentMode :</td>
                                    <td><?=$PaymentMode?></td>
                                </tr>
                                <tr>
                                    <td>Booklet No :</td>
                                    <td><?=$booklet_no?></td>
                                </tr>
                                <tr>
                                    <td>Manual Receipt No. :</td>
                                    <td><?=$receipt_no?></td>
                                </tr>
                                <tr>
                                    <td>Paid upto :</td>
                                    <td>Q<?=$Quarter?></td>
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
</section>

<?php include 'includes/footer.php' ?>