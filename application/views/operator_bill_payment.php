<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>
<style>
	.error{
    color:red;
  }
</style>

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
        <form name="bill_payment" id="bill_payment" action="<?php echo base_url('OperatorPaymentController/insert_receipt_booklet_no'); ?>" method="post">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                        <input type="hidden" name="totalamount" class="checkbox" value="<?=$bill['totalamount']?>">
                        <input type="hidden" name="assessment_id" class="checkbox" value="<?=$bill['assessment_id']?>">
                        <input type="hidden" name="bill_no" class="checkbox" value="<?=$bill['bill_no']?>">
                        <input type="hidden" name="arrearamount" class="checkbox" value="<?=$bill['arrearamount']?>">
                        <input type="hidden" name="penaltyamount" class="checkbox" value="<?=$bill['penaltyamount']?>">
                        <input type="hidden" name="totalamount" class="checkbox" value="<?=$bill['totalamount']?>">
                        <input type="hidden" name="Quarter" class="checkbox" value="<?=$Quarter?>">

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
                <br>
                <div class="row">
                        <div class="col-lg-6 col-sm-12 text-right"> 
                            <label class="form-control-label" name="payment_mode" >Payment Mode <span style="color: red;">*</span></label>
                        </div>
                        <div class="from-group col-lg-6 col-sm-12"> 
                            <select class="col-sm-4 form-control ms-4" name="payment_mode" id="payment_mode" >
                                <option selected disabled>SELECT</option>
                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                            <input type="text" name="cheque_no" id="cheque_no" placeholder="Enter The Cheque No." class="col-lg-8 form-control" style="display: none;">
                        
                        </div>

                </div>
                <br>
                <div class="row">
                            <div class="col-lg-12 text-center MT12">
                                <input type="submit" value="Confirm" class="btn btn-primary">
                                <input type="button" value="Back" class="btn btn-default"onclick="javascript:history.go(-1)">
                            </div>  
                </div>
            </form>
        </div>
      </div>
    </div>
</div>
</section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script type="text/javascript">
  $("#bill_payment").validate({

    errorPlacement: function(label, element) {
            label.addClass('arrow');
            label.insertAfter(element);
        },
    wrapper: 'span',

    rules: {
        payment_mode: {
        required: true
      }
    }
  });
</script> 
<script>
    $(document).ready(function(){
        $('#payment_mode').on('change', function(){
        // 676
        // console.log(this.value);
        if(this.value == 'Cheque'){
            $("#cheque_no").css("display", "");
            $("#cheque_no").addClass("required");
        }
        else{
            $("#cheque_no").removeClass("required");
            $("#cheque_no").css("display", "none");
        }
        });
});
</script>

<?php include 'includes/footer.php' ?>