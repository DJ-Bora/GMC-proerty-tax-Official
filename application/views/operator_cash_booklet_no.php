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
        <form name="booklet_form" id="booklet_form" action="<?php echo base_url('OperatorPaymentController/insert_bill_details'); ?>" method="post">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                        <input type="hidden" name="totalamount" class="checkbox" value="<?=$totalamount?>">
                        <input type="hidden" name="assessment_id" class="checkbox" value="<?=$assessment_id?>">
                        <input type="hidden" name="bill_no" class="checkbox" value="<?=$bill_no?>">
                        <input type="hidden" name="arrearamount" class="checkbox" value="<?=$arrearamount?>">
                        <input type="hidden" name="penaltyamount" class="checkbox" value="<?=$penaltyamount?>">
                        <input type="hidden" name="penaltyamount" class="checkbox" value="<?=$penaltyamount?>">
                        <input type="hidden" name="payment_mode" class="checkbox" value="<?=$payment_mode?>">
                        <input type="hidden" name="Quarter" class="checkbox" value="<?=$Quarter?>">
                    </div>
                    <div class="col-md-6">
                        <label for="form-group booklet_no">Booklet No. <span style="color: red;">*</span></label>
                        <input type="text" name="booklet_no" id="booklet_no" class=" form-control col-md-8" value="">
                    </div>
                    <div class="col-md-6">
                        <label for="form-group receipt_no">Receipt No. <span style="color: red;">*</span></label>
                        <input type="text" name="receipt_no" id="receipt_no" class="form-control col-md-8" value="">
                    </div>
                </div>
                <div class="row">
                            <div class="col-lg-12 text-center MT12" style="padding-top: 20px; padding-left: 22px;">
                                <input type="submit" value="Next" class="btn btn-primary">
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
  $("#booklet_form").validate({

    errorPlacement: function(label, element) {
            label.addClass('arrow');
            label.insertAfter(element);
        },
    wrapper: 'span',

    rules: {
        booklet_no: {
        required: true
      },
      receipt_no: {
        required: true
      }
    }
  });
</script> 


<?php include 'includes/footer.php' ?>