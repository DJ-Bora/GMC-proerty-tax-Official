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
            <h1>Refund Request Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Refund Request Details</li>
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
          <form method="post"  action="<?php echo base_url('Refund_Request_Controller/jc_refund_request_verify');?>" class="comment_form" enctype="multipart/form-data">
            <div class="row">
              <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Name: &nbsp;</label><?=$refund_data->name?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Email: &nbsp;</label><?=$refund_data->email?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Mobile No.: &nbsp;</label><?=$refund_data->mobile_no?>
                    <input type="hidden" name="number" id="number" value="<?=$refund_data->mobile_no?>">
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Payment Mode.: &nbsp;</label><?=$refund_data->payment_mode?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Transaction Date: &nbsp;</label><?=$refund_data->txn_date?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Transaction Amount: &nbsp;</label><?=$refund_data->amount?>
                </div>
                <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Transaction Referece No.: &nbsp;</label><?=$refund_data->txn_referece_no?>
                    <input type="hidden" name="txn_ref_no" id="txn_ref_no" value="<?=$refund_data->txn_referece_no?>">
                </div>
                <div class="form-group col-lg-4">
                </div>
                <div class="form-group col-lg-4">
                </div>
                <div class="form-group col-lg-12">
                    <label class=" form-control-label" >Nature Of Query: &nbsp;</label><?=$refund_data->nature_of_query?>
                </div>
                <div class="form-group col-lg-12">
                    <label class=" form-control-label" >Message : &nbsp;</label><?=$refund_data->message?>
                </div>
                <?php
                    if($refund_data->acc_dept_remark != '')
                    {
                      ?>
                    <div class="form-group col-lg-12">
                        <h4><label class=" form-control-label text-success" >Accounts Department Remark : &nbsp;</label><?=$refund_data->acc_dept_remark?></h4>
                    </div>
                      <?php
                    }
                    if($refund_data->jc_remark != '')
                    {
                ?>
                    <div class="form-group col-lg-12">
                        <h4><label class=" form-control-label text-success" >Joint Commissioner Remark : &nbsp;</label><?=$refund_data->jc_remark?></h4>
                    </div>
                <?php
                    }
                    ?>
            </div>

            <div class="row">
              <div class="card-header col-lg-12 col-sm-12">
                <h3 class="card-title">Payment Proof</h3>
              </div>

                  <div class="form-group col-lg-4" id="namjari_div">
                    <label class=" form-control-label" id="label1">Tranaction Receipt Copy</label><br>  
                                      
                    <?php
                    if($doc){
                      if($doc_extn[1] == 'pdf'){
                        echo '<a href="'.STYLE_URL.'data/refund/'.$doc.'" download="'.$refund_data->txn_referece_no.'-receipt.pdf" data-toggle="tooltip" data-placement="top" title="Download PDF"><img class="size myImgall" id="" src='.STYLE_URL.'data/pdfIcon.png></a>';
                      }
                      else{
                        echo '<img class="size myImgall" id="reMyImg" onclick="reShow()" src='.STYLE_URL.'data/refund/'.$doc.'>';
                      }
                    }else{ echo "NA"; }?>
                  </div>
            </div>
            
                  <div id="myModal" class="modal modall">
                    
                    <!-- The Close Button -->
                    <span class="close">&times;</span>
                    
                    <!-- Modal Content (The Image) -->
                    <img class="modal-content" id="img01">
                    
                    <!-- Modal Caption (Image Text) -->
                    <div id="caption"></div>
                  </div>
            <div class="row">
                    <!--  <div class="col-lg-12 ">
                    <input type="submit" name="submit" class="btn btn-primary" value="Approve">
                    </div> -->

                    <?php
                    // print_r($assmt_list->GeneralFlag);exit;
                    if($this->session->logged['role'] == 21){
                      if($refund_data->status=='3'){
                        echo ' <div class="form-group col-lg-4">
                                <label class=" form-control-label">Status</label>
                                <input type="text" name="status" class="form-control" value="Approved" readonly>
                              </div>';
                      }  

                      elseif($refund_data->status=='2'){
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
                        echo '<div class="form-group col-lg-2">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                <input type="button" name="verify_stat" class="btn btn-danger form-control" value="Reject" data-toggle="modal" data-target="#rejectionModal">
                              </div>';
                          }
                          echo '<div class="form-group col-lg-2" style="display:none;">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                <input type="hidden" name="remark_submit" id="remark_submit"></span>
                                <input type="submit" name="verify_stat" class="btn btn-info form-control" value="Approve" id="approveBtn">
                                </div>';
                                
                        echo '<div class="form-group col-lg-2" style="display:none;">
                                <label class=" form-control-label" id="label1">&nbsp;</label>
                                
                                <input type="submit" name="verify_stat" class="btn btn-warning form-control" value="Reject" id="rejectBtn">
                              </div>';

                      }
                        
                        ?>   
                        
            </div>
          </form>
        </div>
      </div>
    </div>
</div>
</section>

<!-- Modal HTML -->
<div id="confirmationModal" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">        
        <h4 class="modal-title w-100">Are you sure?</h4>  
      </div>
      <div class="modal-body">
        <p>I am personally satisfied all documents are correct.</p>
        <label class=" form-control-label">Remark</label>
        <input type="text" name="remark" id="remark" placeholder="Enter Your Remark" class="form-control">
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
        <label class=" form-control-label">Remark</label>
        <input type="text" name="remark2" id="remark2" placeholder="Enter Your Remark" class="form-control">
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
    var remark = $("#remark").val();
    $("#remark_submit").val(remark);
    
    $( "#approveBtn" ).click();
  }
  function clickRejectBtn(){
    var remark = $("#remark2").val();
    $("#remark_submit").val(remark);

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

  // FOR DOCUMENT View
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
