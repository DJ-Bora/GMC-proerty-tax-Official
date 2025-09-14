<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>New Assessment</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Assessment Details</li>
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
          <h3 class="card-title">Owner Details</h3>
        </div>
        <div class="card-body card-block">
          <form method="post" action="" class="comment_form" enctype="multipart/form-data">
          <div class="row">
                        <div class="form-group col-lg-12">
                            <label class=" form-control-label" ><?=$msg?></label>
                        </div>
                      
          </div>

          <div class="row">
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >OwnerName </label>
                            <input type="text" name="ownername" id="ownername" value="<?=$assmt_info['OwnerName']?>" class="form-control" readonly>
                        </div>

                         <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Assessment Key </label>
                            <input type="text" name="ownername" id="ownername" value="<?=$assmt_info['AssessmentKey']?>" class="form-control" readonly>
                        </div>
                      
          </div>
          
         
          </form>
        </div>
      </div>
    </div>
</div>
</section>

<?php include 'includes/footer.php' ?>
