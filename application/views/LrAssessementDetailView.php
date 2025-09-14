<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1> Assessment Details</h1>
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
          <form method="post"  action="<?php echo base_url('Selfassesment/assessment_verify');?>" class="comment_form" enctype="multipart/form-data">
          <div class="row">
                         <div class="form-group col-lg-12">
                            <label class=" form-control-label" >Assessment Key: &nbsp;</label><?=$assmt_list->AssessmentKey?>
                            <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$assmt_list->AssessmentKey?>" class="form-control" readonly>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >OwnerName: &nbsp;</label><?=$assmt_list->OwnerName?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Father's Name: &nbsp;</label><?=$assmt_list->FatherName?>
                        </div>
          </div>
          <div class="row">
                        <div class="card-header col-lg-12 col-sm-12">
                              <h3 class="card-title">Property details </h3>
                            </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Holding Number: &nbsp;</label><?=$assmt_list->HoldingNo?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Arv: &nbsp;</label><?=$assmt_list->GrossArv?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Zone: &nbsp;</label><?=$Zone?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Ward No.: &nbsp;</label><?=$assmt_list->Ward?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Road Name: &nbsp;</label><?=$RoadName?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Road No.: &nbsp;</label><?=$assmt_list->RoadNo?>
                        </div>
                        <div class="form-group col-lg-4">
                          <label class=" form-control-label" >Location: &nbsp;</label><?=$RoadName?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Land Mark: &nbsp;</label><?=$assmt_list->LocationName?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >House No.: &nbsp;</label><?=$assmt_list->HouseNo?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Lane: &nbsp;</label><?=$assmt_list->LaneDetails?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >By Lane: &nbsp;</label><?=$assmt_list->ByLaneDetails?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Land_type: &nbsp;</label><?=$Land_type?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Dag No.: &nbsp;</label><?=$assmt_list->dag_no?>
                        </div>
                        <div class="form-group col-lg-4">
                            <label class=" form-control-label" >Patta No.: &nbsp;</label><?=$assmt_list->patta_no?>
                        </div>
          </div>


          <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <h3 class="card-title">Tax details </h3>
                            </div>
                            <!-- <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Grossarv</label>
                              <input type="text" name="Grossarv" id="Grossarv" class="form-control" 
                              value="<?=$GrossArv?>" readonly>
                            </div> -->
                           
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">General Tax (Qtrly)</label>
                              <input type="text" name="generaltax" id="generaltax" class="form-control" value="<?=$assmt_list->GeneralTax?>" readonly>
                            </div>
                            
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Light Tax (Qtrly)</label>
                              <input type="text" name="lighttax" id="lighttax" class="form-control" value="<?=$assmt_list->LightTax?>" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Water Tax (Qtrly)</label>
                              <input type="text" name="watertax" id="watertax" class="form-control" value="<?=$assmt_list->WaterTax?>" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">Scavanging Tax (Qtrly)</label>
                              <input type="text" name="scavangingtax" id="scavangingtax"  class="form-control" value="<?=$assmt_list->ScavengingTax?>" readonly>
                            </div>
                            <div class="form-group col-lg-4">
                              <label class=" form-control-label" id="label1">UrbanTax (Annually)</label>
                              <input type="text" name="urbantax" id="urbantax" class="form-control" value="<?=$assmt_list->UrbanTax?>" readonly>
                            </div>
          </div>
        
          
         
          </form>
        </div>
      </div>
    </div>
</div>
</section>

<?php include 'includes/footer.php' ?>
