<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Re-Assessment</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Re-Assessment</li>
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
        </div>
        <div class="card-body card-block">
          <form method="post" action="AssessmentMutationController/fetch_assessementkey" class="comment_form" id="form" enctype="multipart/form-data">
          <div class="row">
                        <div class="form-group col-lg-4">
                             <label class=" form-control-label" >Assessment Key</label>

                            <input type="text" name="AssessmentKey" id="AssessmentKey" placeholder="Assessment Id (e.g: XX-XX-XXXXXXXX)" class="form-control">
                        </div>

                        <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Re-Assessment Type</label>
                             

                              <select  name="wefQtr"  class=" form-control col-sm-12 ms-4" >
                               <option value='General'>General
                               <option value='Mutation'>Mutation
                              
                              </select>
                        </div>



                        <div class="col-lg-8">
                            <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                        </div>
          </form>
        </div>
      </div>
    </div>
</div>
</section>

<?php include 'includes/footer.php' ?>
