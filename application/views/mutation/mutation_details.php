
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<style>
    .error{
    color:red;
  }

  /* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

</style>


<div class="container">
    <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Update Your Property Details</h4><hr></div>
            <form method="post"  action="<?php echo base_url('Mutation_Controller/getOlddata');?>" class="comment_form" id="AssessmentCreation" name="AssessmentCreation" enctype="multipart/form-data">
                <div class="row">
                  <div class="form-group col-lg-4">
                    <label class=" form-control-label" >Stamp Duty Issued Duration: <span style="color: red;">*</span></label>
                    <select  name="stamp_duty_duration" id="stamp_duty_duration"  class=" form-control col-sm-12 ms-4" >
                      <option selected disabled>SELECT</option>
                      <option value="0">SELF</option>
                      <option value="1">Less Then 1 Year</option>
                      <option value="2">More Then 1 Year</option>
                    </select>
                    <div class="payment-mode-sub text-info">[e.g. The owner's name should be changed to the name of a family member please select SELF]</div>
                  </div>
                  <div class="form-group col-lg-4">
                    <label for="">Stamp Duty Amount<span style="color: red;">*</span></label>
                    <input type="text" name="amount" id="amount" class="form-control">
                  </div>
                  <div class="form-group col-lg-4">
                    <label for="">Stamp Duty Document(Sale Deed)<span style="color: red;">*</span></label>
                    <input type="file" name="stamp_duty" id="stamp_duty" onchange="validateFile(this.files[0],this.id)"><br>
                    <span class="error" id="err_olddoc"></span>
                  </div>
                </div>
                <input type="hidden" name="assmnt_key" id="assmnt_key" value="<?=$AssessmentKey?>" class="form-control" readonly>
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-center">
                        <input type="submit" name="submit" class="btn btn-primary" value="Next >>" id="step1" >
                    </div>
                </div>
            </form>
            
            </div>
        </div>
    </div>
</div>

                              
<?php include viewPath('footer');?>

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
      stamp_duty: {
        required: true
      },
      amount: {
        required: true
      },
      stam_duty_duration: {
        required: true
      }
      
    }
  });
</script> 