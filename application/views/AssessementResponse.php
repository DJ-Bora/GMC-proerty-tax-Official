<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Assessment Created</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">New Assessment</li>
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
        <div class="card-body card-block">
        <form method="post"  action="<?php echo base_url('Selfassesment/SelfAssessmentPayment');?>" class="comment_form" enctype="multipart/form-data">
            <div class="row">
                <div class="form-group col-lg-12">
                    <label class=" form-control-label" ></label>
                </div>   
            </div>

            <div class="row">
                <div class="form-group col-lg-12">
                    <label class=" form-control-label" style="color:green;"><h3><?=$msg?></h3> </label>
                </div>

                <div class="form-group col-lg-12">
                  <div style="color: green;">
                    <label class=" form-control-label" style="color: red;">Your Assessment Key: &nbsp;</label><?=$post_data['AssessmentKey']?><br>
                    <label class=" form-control-label" style="color: red;">Your Holding No: &nbsp;</label><?=$holding_no?>
                  </div>
                    <!-- <span class="badge badge-danger">Please do the payment to generate your Assessment ID</span> -->
                    <!-- <label class=" form-control-label" style="color:green;"><h5>Assessment Key : <?=$assmt_key?> </h5> </label> -->
                    <input type="hidden" name="AssessmentKey" value='<?=$post_data['AssessmentKey']?>'>
                    <input type="hidden" name="totalquarterlytax" value='<?=$post_data['totalquarterlytax']?>'>
                    <input type="hidden" name="urbantax" value='<?=$post_data['urbantax']?>'>
                    <input type="hidden" name="previouspanalty" value='<?=$post_data['previouspanalty']?>'>
                    <input type="hidden" name="penalty" value='<?=$post_data['penalty']?>'>
                    <input type="hidden" name="totalamount" value='<?=$post_data['totalamount']?>'>
                </div>                 
            </div>
            <div class="col-lg-7 text-right">
                <!-- <input type="button" class="btn btn-danger" value="Bill Generate"> -->
                <input type="button" class="btn btn-default" onclick="javascript:history.go(-4)" value="Back To Dashboard">
                <!-- <input type="submit" class="btn btn-primary" onclick="" value="PAY NOW"> -->
            </div>
        </form>
        </div>
      </div>
    </div>
</div>
</section>

<?php include 'includes/footer.php' ?>