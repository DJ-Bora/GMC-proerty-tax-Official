
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<style>
  .error{
    color:red;
  }
  .mapp:hover{
    color: red;
  }
</style>
<div class="container">
      <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Old Holding Details</h4>

                <?php
                  // echo $csc;
                  if($csc == 'CSC')
                  {
                    ?>
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="float: right;">
                            CSC
                        </button>
                    <div class="dropdown-menu dropdown-menu-right">
                            <?php if(isset($_SESSION['csc']['user'] ) && !empty($_SESSION['csc']['user'] )){ ?>
                                <div class="row">
                                    <ul class="navbar-nav ml-auto">
                                        <li class="nav-item">
                                            <!-- <img src="<?=STYLE_URL;?>assets/images/csc.png"> -->
                                        <!-- </li> -->
                                        <li class="nav-item">
                                            <ul class="navbar-nav ml-auto mt-3 mt-lg-0">
                                                <li class="nav-item px-lg-2 dropdown d-menu">
                                                    <a class="nav-link dropdown-toggle" href="#" id="dropdown01"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="d-inline-block d-lg-none icon-width">
                                                            <i class="far fa-caret-square-down"></i></span>Hi , <b><?=$_SESSION['csc']['user']->username;?></b>
                                                            <polyline points="6 9 12 15 18 9"></polyline></svg>
                                                    </a>
                                                    <div class="dropdown-menu shadow-sm sm-menu" aria-labelledby="dropdown01">
                                                        <a class="dropdown-item"
                                                            href="<?=base_url('Csc/csclogout');?>">Logout</a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <?php }else{?>
                                <a href="<?=base_url('Csc/csclogin');?>">Login<img src="<?=STYLE_URL;?>assets/images/login.png"></a>
                                <?php }?>
                        </div>
                     <!-- <a class="dropdown-item" href="<?=base_url('Csc/csclogout');?>">Logout</a> -->
              <?php
                  }
              ?>
            
            </div>
           <form method="post"  action="<?php echo base_url('OldHoldingAssessmentController/old_holding_record');?>" class="comment_form" id="AssessmentCreation" name="AssessmentCreation" enctype="multipart/form-data">
            <div class="row">
                            <div class="card-header col-lg-12 col-sm-12">
                              <!-- <h4 >Owner Details</h4> -->
                            </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Old Holding No.<span style="color: red;"> *</span></label>
                              <input type="text" name="oldholding" id="oldholding" placeholder="Enter Your Old Holding No." class="form-control">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Owner Name<span style="color: red;"> *</span></label>
                              <input type="text" name="name" id="name" placeholder="Enter Owner Name" class="form-control">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Old Ward No.<span style="color: red;"> *</span></label>
                              <input type="text" name="oldward" id="oldward" placeholder="Enter Old Ward No." class="form-control">
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Yearly Tax Amount<span style="color: red;"> *</span></label>
                              <input type="number" name="ytax" id="ytax" placeholder="Enter Yearly Tax Amount" class="form-control" min=1>
                          </div>
                          <div class="form-group col-lg-4">
                              <label class=" form-control-label" >Tax Paid Upto<span style="color: red;"> *</span></label>
                              <select  name="taxpaidupto" id="taxpaidupto" class=" form-control col-sm-12 ms-4" >
                                      <option selected disabled>SELECT</option>

                                      <?php foreach ($tax_paid_upto as $year){ ?>
                                          <option value="<?php echo $year?>"><?php echo $year?></option>    
                                      <?php }?>
                                      
                                    </select>
                          </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-4">
                  <label for="">Old Holding Document<span style="color: red;">*</span></label>
                  <input type="file" name="olddoc" id="olddoc" onchange="validateFile(this.files[0],this.id)"><br>
                  <span class="error" id="err_olddoc"></span>
              </div>
              <div class="form-group col-lg-4">
                  <label for="">Tax Paid Receipt</label>
                  <input type="file" name="old_receipt" id="Old_receipt" onchange="validateFile(this.files[0],this.id)"><br>
                  <span class="error" id="err_Old_receipt"></span>
              </div>
           </div>
            <div class="row">
                        <div class="col-lg-12 col-sm-12">
                         <input type="submit" name="submit" class="btn btn-primary" value="Submit" id="step1"> <!-- disabled="true" -->
                        </div>
            </div>
                        
          </form>
        </div>
      </div>

</div>

                              
<?php include 'footer.php' ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script>
function validateFile(value,no)
  {
      var fileExtension = ['jpeg','jpg', 'png', 'pdf'];
      var filename = value;
      // Use a regular expression to trim everything before final dot
      var image_type = filename.type;
      var extension_split = image_type.split("/");
      var extension = extension_split[1];
      // alert(extension);   
      if(value.size > 0)
      {
          if ($.inArray(extension, fileExtension) == -1) {
              $('#'+no).val('');
              $('#err_'+no).text("Only these formats are allowed : "+fileExtension.join(', '));
          }
          else
          {
              var sizeInMb = value.size/1024; 
              // var sizeLimit= 1024*2; // if you want 5 MB // 2 
              var sizeLimit= 1024;
              if(sizeInMb > sizeLimit) {
                  $('#file_err').empty();
                  $('#'+no).val('');
                  $('#err_'+no).text('Sorry the file exceeds the maximum size of 1 Mb!');
                  return false;
              }
              else 
              {
                  $('#err_'+no).empty();
                  return true;
              }
          }
      }
      else{
          $('#'+no).val('');
          $('#err_'+no).text("File Size is 0 Kb Please Check Your file");
      }
  }
</script>

<script type="text/javascript">
  $("#AssessmentCreation").validate({

    errorPlacement: function(label, element) {
            label.addClass('arrow');
            label.insertAfter(element);
        },
    wrapper: 'span',

    rules: {
      oldholding: {
        required: true
      },
      name: {
        required: true
      },
      oldward: {
        required: true
      },
      ytax: {
        required: true
        // digits: true
      },
      taxpaidupto: {
        required: true
      },
      olddoc: {
        required: true
      }
      
    }
  });
</script> 