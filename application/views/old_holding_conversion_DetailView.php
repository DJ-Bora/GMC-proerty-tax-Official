<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>
<style>
  .size{
    width: 100px;
  }
  .myImgall {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
  }

  .myImgall:hover {opacity: 0.7;}

  /* The Modal (background) */
  .modall {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
    padding-left: 250px;
  }

  /* Modal Content (Image) */
  .modal-content {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
  }

  /* Caption of Modal Image (Image Text) - Same Width as the Image */
  #caption {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
    text-align: center;
    color: #ccc;
    padding: 10px 0;
    height: 150px;
  }

  /* Add Animation - Zoom in the Modal */
  .modal-content, #caption {
    animation-name: zoom;
    animation-duration: 0.6s;
  }

  @keyframes zoom {
    from {transform:scale(0)}
    to {transform:scale(1)}
  }

  /* The Close Button */
  .close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
  }

  .close:hover,
  .close:focus {
    color: #bbb;
    text-decoration: none;
    cursor: pointer;
  }

  /* 100% Image Width on Smaller Screens */
  @media only screen and (max-width: 700px){
    .modal-content {
      width: 100%;
    }
  }
  
</style>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Old Conversion List</h1>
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
                  <input type="hidden" name="BuildingType" id="BuildingType" value="<?=$assmt_list->BuildingType?>" class="form-control" readonly>
                  <input type="hidden" name="LandType" id="LandType" value="<?=$assmt_list->LandType?>" class="form-control" readonly>
              </div>
              <div class="form-group col-lg-4">
                  <label class=" form-control-label" >OwnerName: &nbsp;</label><?=$assmt_list->OwnerName?>
              </div>
              <div class="form-group col-lg-4">
                  <label class=" form-control-label" >Father's Name: &nbsp;</label><?=$assmt_list->FatherName?>
              </div>
              <div class="form-group col-lg-4">
                  <label class=" form-control-label" >Date of Assessment: &nbsp;</label><?=$assmt_list->DateOfAssessment?>
                  <input type="hidden" name="number" id="number" value="<?=$assmt_list->MobileNo1?>">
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
                    <label class=" form-control-label" >Old Holding Number: &nbsp;</label><?=$assmt_list->HoldingNo_Old?>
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
                    <label class=" form-control-label" >Building Type: &nbsp;</label><?=$BuildingType?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Building Usage: &nbsp;</label><?=$BuildingUsage?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Land type: &nbsp;</label><?=$Land_type?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Dag No.: &nbsp;</label><?=$assmt_list->dag_no?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Patta No.: &nbsp;</label><?=$assmt_list->patta_no?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Tax Paid Upto: &nbsp;</label><?=$tax_paid_upto?>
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
            <div class="row">
            <div class="card-header col-lg-12 col-sm-12">
                    <h3 class="card-title">Old Documents</h3>
                  </div>

                      <div class="form-group col-lg-4" id="namjari_div">
                        <label class=" form-control-label" id="label1">Old Holding Document</label><br>  
                                          
                        <?php
                        if($old_holding_doc){
                          if($old_doc_extn[1] == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$old_holding_doc.'" download="'.$assmt_list->AssessmentKey.'-Old-Holding-Document.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg" onclick="reShow()" src='.STYLE_URL.'data/documents/'.$old_holding_doc.'>';
                          }
                        }else{ echo "NA"; }?>
                      </div>

                      <div class="form-group col-lg-4" id="namjari_div">
                        <label class=" form-control-label" id="label1">Old Holding Money Receipt</label><br>  
                                          
                        <?php
                        if($old_holding_receipt){
                          if($old_receipt_extn[1] == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$old_holding_receipt.'" download="'.$assmt_list->AssessmentKey.'-Old-Holding-Receipt.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg" onclick="reShow()" src='.STYLE_URL.'data/documents/'.$old_holding_receipt.'>';
                          }
                        }else{ echo "NA"; }?>
                      </div>

                     

            </div>
            <div class="row">
                  <div class="card-header col-lg-12 col-sm-12">
                    <h3 class="card-title">New Uploaded Files</h3>
                  </div>
                  <?php 
                  foreach ($document as $doc) { 
                    ?>
                      <?php if($doc->document_id == 1) {?>
                      <div class="form-group col-lg-4" id="namjari_div">
                        <label class=" form-control-label" id="label1">Jama Bandi/ Namjari</label><br>  
                                          
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-JamaBandi-Namjari.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg" onclick="reShow()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>

                    <?php if($doc->document_id == 2) {;?>
                      <div class="form-group col-lg-4" id="saledeed_div">
                        <label class=" form-control-label" id="label1">Sale Deed</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-SaleDeed.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg1" onclick="reShow1()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 3) {?>
                      <div class="form-group col-lg-4" id="permission_div">
                        <label class=" form-control-label" id="label1">Building Permission</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-BuildingPermission.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg2" onclick="reShow2()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 4) {?>
                      <div class="form-group col-lg-4" id="machinecost_div">
                        <label class=" form-control-label" id="label1">Machine Cost</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-MachineCost.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg3" onclick="reShow3()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>

                    <?php if($doc->document_id == 5) {?>
                      <div class="form-group col-lg-4" id="allotment_div">
                        <label class=" form-control-label" id="label1">Builder Allotment/ Possession Letter</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-BuilderAllotment-PossessionLetter.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg4" onclick="reShow4()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 6) {?>
                      <div class="form-group col-lg-4" id="idproof_div">
                        <label class=" form-control-label" id="label1">ID Proof</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-IDProof.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg5" onclick="reShow5()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 7) {?>
                      <div class="form-group col-lg-4" id="housephoto_div">
                        <label class=" form-control-label" id="label1">Building/ House Photo (font view)</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-Building-HousePhoto.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg6" onclick="reShow6()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>

                    <?php if($doc->document_id == 8) {?>
                      <div class="form-group col-lg-4" id="Affidavit_div">
                        <label class=" form-control-label" id="label1">Affidavit</label><br>                    
                        <?php if($doc->Doucments){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/documents/'.$doc->Doucments.'" download="'.$doc->AssessmentKey.'-Affidavit.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg7" onclick="reShow7()" src='.STYLE_URL.'data/documents/'.$doc->Doucments.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                  <?php }?>


                  <div id="myModal" class="modal modall">
                    
                    <!-- The Close Button -->
                    <span class="close">&times;</span>
                    
                    <!-- Modal Content (The Image) -->
                    <img class="modal-content" id="img01">
                    
                    <!-- Modal Caption (Image Text) -->
                    <div id="caption"></div>
                  </div>
            </div>
            <?php if($if_query['count'] >0){?>
              <div class="row">
                <div class="col-md-12">
                  <h5>Re-Uploaded Files</h5>
                  <hr>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <h6><span class="badge badge-primary">Query Raised</span></h6>
                  <table class="table table-condensed table-bordered">
                    <tr>
                      <th width="15%">Date</th>
                      <th width="25%">Remark</th>
                      <th width="30%">Documents Asked</th>
                      <th width="30%">Status</th>
                    </tr>
                    <tr>
                      <td>
                        <?php
                          $date = new DateTime($if_query['result']->CreatedOn);
                          $date = $date->format('d-m-Y');
                          echo $date;
                        ?>
                      </td>
                      <td><?= $if_query['result']->Remarks?></td>
                      <td>
                        <?php
                          $documnets  = $if_query['result']->require_docs;
                          $docs = explode(",", $documnets);
                          
                          foreach ($docs as $doc) {
                            if($doc == 1){
                              echo '<span>JAMABANDI / NAMJARI</span><br>';
                            }
                            if($doc == 2){
                              echo '<span>SALEDEED</span><br>';
                            }
                            if($doc == 3){
                              echo '<span>BUILDING PERMISSION</span><br>';
                            }
                            if($doc == 4){
                              echo '<span>MACHINE COST</span><br>';
                            }
                            if($doc == 5){
                              echo '<span>BUILDER ALLOTMENT / POSSESSION LETTER</span><br>';
                            }
                            if($doc == 6){
                              echo '<span>ID PROOF</span><br>';
                            }
                            if($doc == 7){
                              echo '<span>BUILDING / HOUSE PHOTO</span><br>';
                            }
                            if($doc == 8){
                              echo '<span>AFFIDAVIT</span><br>';
                            }
                          }
                        ?>
                      </td>
                      <td>
                        <?php if($reupload_count > 0){
                          $date1 = new DateTime($reuploads[0]->uploaded_on);
                          $date1 = $date1->format('d-m-Y');
                        ?>
                          <span class="text-success">Document Submitted on <?=$date1?></span>
                        <?php } else {?>
                          <span class="text-danger">Document Not Yet Submitted</span>
                        <?php } ?>
                      </td>
                    </tr>
                  </table>
                </div>
              </div>

              <!-- SHOW REUPLOADED DOCS -->
              <div class="row">
                
                  <?php foreach ($reuploads as $doc) { ?>

                    <?php if($doc->document_id == 1) {?>
                      <div class="form-group col-lg-4" id="namjari_div">
                        <label class=" form-control-label" id="label1">Jama Bandi/ Namjari</label><br>  
                                          
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-JamaBandi-Namjari.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg" onclick="reShow()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>

                    <?php if($doc->document_id == 2) {?>
                      <div class="form-group col-lg-4" id="saledeed_div">
                        <label class=" form-control-label" id="label1">Sale Deed</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-SaleDeed.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg1" onclick="reShow1()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 3) {?>
                      <div class="form-group col-lg-4" id="permission_div">
                        <label class=" form-control-label" id="label1">Building Permission</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-BuildingPermission.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg2" onclick="reShow2()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 4) {?>
                      <div class="form-group col-lg-4" id="machinecost_div">
                        <label class=" form-control-label" id="label1">Machine Cost</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-MachineCost.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg3" onclick="reShow3()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>

                    <?php if($doc->document_id == 5) {?>
                      <div class="form-group col-lg-4" id="allotment_div">
                        <label class=" form-control-label" id="label1">Builder Allotment/ Possession Letter</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-BuilderAllotment-PossessionLetter.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg4" onclick="reShow4()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 6) {?>
                      <div class="form-group col-lg-4" id="idproof_div">
                        <label class=" form-control-label" id="label1">ID Proof</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-IDProof.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg5" onclick="reShow5()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                    
                    <?php if($doc->document_id == 7) {?>
                      <div class="form-group col-lg-4" id="housephoto_div">
                        <label class=" form-control-label" id="label1">Building/ House Photo (font view)</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-Building-HousePhoto.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg6" onclick="reShow6()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>

                    <?php if($doc->document_id == 8) {?>
                      <div class="form-group col-lg-4" id="Affidavit_div">
                        <label class=" form-control-label" id="label1">Affidavit</label><br>                    
                        <?php if($doc->documents){
                          if($doc->doc_ext == 'pdf'){
                            echo '<a href="'.STYLE_URL.'data/objection_docs/'.$doc->documents.'" download="'.$doc->AssessmentKey.'-Affidavit.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                          }
                          else{
                            echo '<img class="size myImgall" id="reMyImg7" onclick="reShow7()" src='.STYLE_URL.'data/objection_docs/'.$doc->documents.'>';
                          }
                        }
                        else{ echo "NA"; }?>
                      </div>
                    <?php }?>
                  <?php }?>
                  
                
              </div>
            <?php }?>
            

            <div class="row">
                    <!--  <div class="col-lg-12 ">
                    <input type="submit" name="submit" class="btn btn-primary" value="Approve">
                    </div> -->

                    <?php
                    // print_r($assmt_list->GeneralFlag);exit;
                    if($this->session->logged['role'] == 8){
                      if($assmt_list->GeneralFlag=='SRA'){
                        echo ' <div class="form-group col-lg-4">
                                <label class=" form-control-label">Status</label>
                                <input type="text" name="status" class="form-control" value="Approved" readonly>
                              </div>';
                      }  

                      elseif($assmt_list->GeneralFlag=='SRR'){
                        echo '<div class="form-group col-lg-4">
                                <label class=" form-control-label">Status</label>
                                <input type="text" name="status" class="form-control" value="Rejected" readonly>
                              </div>';
                      }

                      else{
                        //OPEN MODAL
                        echo '<div class="form-group col-lg-2">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                <input type="button" name="verify_stat" class="btn btn-info form-control" value="Approve" data-toggle="modal" data-target="#confirmationModal">
                              </div>';
                        //Reject button
                        // echo '<div class="form-group col-lg-2">
                        //         <label class=" form-control-label" id="label1">&nbsp;</label>
                        //         <input type="button" name="verify_stat" class="btn btn-warning form-control" value="Reject" data-toggle="modal" data-target="#rejectionModal">
                        //       </div>';
                        echo '<div class="form-group col-lg-2" style="display:none;">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                <input type="submit" name="verify_stat" class="btn btn-info form-control" value="Approve" id="approveBtn">
                              </div>';

                        echo '<div class="form-group col-lg-2" style="display:none;">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                <input type="submit" name="verify_stat" class="btn btn-warning form-control" value="Reject" id="rejectBtn">
                              </div>';
                              // if($if_query['count']){
                                echo '<div class="form-group col-lg-2">
                                      <label class=" form-control-label" id="label1">&nbsp;</label> 
                                      <input type="button" name="raise_querry" class="btn btn-warning form-control" value="Raise Query" data-toggle="modal" data-target="#modal-objection">
                                    </div> ';
                              // }
                              // else{
                              //   echo '<div class="form-group col-lg-2">
                              //         <label class=" form-control-label" id="label1">&nbsp;</label> 
                              //         <input type="button" name="raise_querry" class="btn btn-warning form-control" value="Raise Query" data-toggle="modal" data-target="#modal-objection">
                              //       </div> ';
                              // }
                              
                              
                          }

                      }
                        
                        ?>   
                        
            </div>
          </form>
        </div>
      </div>
    </div>
</div>
</section>

<div class="modal fade" id="modal-objection">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Raise Querry</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form method="post" action="<?php echo base_url('Operator_old_holding_list_Controller/submit_objection');?>" class="comment_form"  enctype="multipart/form-data" onsubmit="valthisform();">

        <div class="modal-body">
          <div class="row">
            <input type="hidden" name="AssessmentKey" id="AssessmentKey" value="<?=$assmt_list->AssessmentKey ?>"/>
              <div class="form-group col-lg-12">
                  <label class="form-control-label">Remarks</label>
                  <textarea name="remarks" id="remarks"class="form-control"></textarea>
                  <input type="hidden" name="number" id="number" value="<?=$assmt_list->MobileNo1?>">
              </div>
          </div>
          <div class="row">
              <div class="form-group col-lg-12">
                  <label class="form-control-label">Attached Docs</label>
                  <br>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox1" value="1">
                    <label class="form-check-label" for="inlineCheckbox1">Jama Bandi/ Namjari</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox2" value="2">
                    <label class="form-check-label" for="inlineCheckbox2">Sale Deed</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox3" value="3">
                    <label class="form-check-label" for="inlineCheckbox3">Building Permission</label>
                  </div>
                  <div class="form-check form-check-inline" >
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox4" value="4">
                    <label class="form-check-label" for="inlineCheckbox4">Machine Cost</label>
                  </div>
                  <div class="form-check form-check-inline" >
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox5" value="5">
                    <label class="form-check-label" for="inlineCheckbox5">Builder Allotment/ Possession Letter</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox6" value="6">
                    <label class="form-check-label" for="inlineCheckbox6">ID Proof</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox7" value="7">
                    <label class="form-check-label" for="inlineCheckbox7">Building/ House Photo (font view)</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="inlineCheckbox[]" id="inlineCheckbox8" value="8">
                    <label class="form-check-label" for="inlineCheckbox8">Affidavit</label>
                  </div>
              </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="obj_btn" value="obj_btn">Submit</button>

        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal HTML -->
<div id="confirmationModal" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">        
        <h4 class="modal-title w-100">Are you sure?</h4>  
      </div>
      <div class="modal-body">
        <p>I am personally satisfied all documents are correct.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" onclick="clickApproveBtn();">Approve</button>
      </div>
    </div>
  </div>
</div> 

<!-- Modal HTML -->
<div id="rejectionModal" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">        
        <h4 class="modal-title w-100">Are you sure?</h4>  
      </div>
      <div class="modal-body">
        <p>I am personally satisfied documents are not correct.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" onclick="clickRejectBtn();">Reject</button>
      </div>
    </div>
  </div>
</div> 
        

<script>
  function clickApproveBtn(){
    $( "#approveBtn" ).click();
  }
  function clickRejectBtn(){
    $( "#rejectBtn" ).click();
  }
  function valthisform() {
      var checkboxs=document.getElementsByName("inlineCheckbox[]");
      var okay=false;
      for(var i=0,l=checkboxs.length;i<l;i++) {
          if(checkboxs[i].checked) {
              okay=true;
              break;
          }
      }
      if (!okay) { 
          alert("Please Select One Document Option");
          event.preventDefault();
      } else {
      }
  }

  function show()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show1()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg1");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show2()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg2");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show3()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg3");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show4()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg4");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show5()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg5");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show6()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg6");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function show7()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg7");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }


  // FOR REUPLOADED DOCUMENTS
  function reShow()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow1()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg1");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow2()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg2");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow3()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg3");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow4()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg4");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow5()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg5");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow6()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg6");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }
  function reShow7()
  { 
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("reMyImg7");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function(){
      modal.style.display = "block";
      modalImg.src = this.src;
      captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
  }

</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/toastr/toastr.min.js"></script>

<script type="text/javascript">
  <?php if($this->session->flashdata('success')){ ?>
      toastr.success("<?php echo $this->session->flashdata('success'); ?>");
  <?php }else if($this->session->flashdata('error')){  ?>
      toastr.error("<?php echo $this->session->flashdata('error'); ?>");
  <?php }else if($this->session->flashdata('warning')){  ?>
      toastr.warning("<?php echo $this->session->flashdata('warning'); ?>");
  <?php }else if($this->session->flashdata('info')){  ?>
      toastr.info("<?php echo $this->session->flashdata('info'); ?>");
  <?php } ?>
</script>
<?php include 'includes/footer.php' ?>
