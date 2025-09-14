<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Assessment</h1>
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
        </div>
        <div class="card-body card-block">

          <table class="table table-bordered table-striped lrAssmtRecord">
             <thead>
               <tr>
                 <th>AssessmentKey</th>
                 <th>Holding No</th>
                 <th>OwnerName</th>
                 <th>Location</th>
                 <th>&nbsp;</th>

               </tr>
             </thead>
             <tbody>
               <?php
                 if(!empty($assmt_list))
                 {
                   foreach($assmt_list as $record)
                   { ?>
                     <tr>
                       <th><?php echo $record->AssessmentKey ?></th>       
                       <td><?php echo $record->HoldingNo ?></td>       
                       <!-- <td><?php echo $record->variety ?></td> -->
                       <td><?php echo $record->OwnerName ?></td>
                       <td><?php echo $record->LocationName ?></td>
                       <td><a href="<?php echo base_url('LrAssesment/lrAssesmentDetails/'.$record->AssessmentKey);?>">View</td>
                    
                      
                     </tr>
                   <?php }
                 } ?>
             </tbody>
           </table>
          
        </div>
      </div>
    </div>
</div>
</section>

<?php include 'includes/footer.php' ?>


