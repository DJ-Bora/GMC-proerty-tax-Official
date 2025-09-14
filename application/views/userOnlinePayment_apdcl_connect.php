
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>

<style>
    .error{
    color:red;
  }
</style>

<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Connect With Apdcl Consumer ID </h4></div>
					<form name="apdcl_connect" id="apdcl_connect" method="post" action="<?php echo base_url('QuickPayController/userOnlinePayment'); ?>">
                        <div class="col-md-4" style="padding-top: 33px; padding-bottom: 20px;">
								<div class="form-group">
                                    <label>Enter Your Assessment Id:</label>
                                    <input type="text" class="form-control" name="assessment_id" id="assessment_id">
								</div>
								<div class="form-group">
                                    <label>Enter Your Apdcl Consumer ID:</label>
                                    <input type="number" class="form-control name" name="apdcl_consumer_id" id="apdcl_consumer_id">
								</div>
								<div class="form-group">
                                    <!-- <label>Enter Your Apdcl Consumer ID:</label>
                                    <input type="number" class="form-control name" name="apdcl_consumer_id" id="apdcl_consumer_id"> -->
                                    <p id="field"></p>
                                    <p id="field1"></p>
                                    <p id="field2"></p>
                                    <p id="field3"></p>
								</div>
                                <input type="button" value="Add More Connection" id="1" onclick="Add_field()" class="btn btn-primary">        
                                <input type="button" value="Add More Connection" id="2" onclick="Add_field1()" class="btn btn-primary">        
                                <input type="button" value="Add More Connection" id="3" onclick="Add_field2()" class="btn btn-primary">        
                                <input type="button" value="Add More Connection" id="4" onclick="Add_field3()" class="btn btn-primary">        
                            </div>
                            <div class="col-lg-12 MT20"style="padding-left: 29px;">
                                <input type="submit" name="submit" value="&nbsp;Submit &nbsp;" class="btn green" style="background-color: #2a75bb; color:white;">
                                <input type="button" value="Cancel" onclick="javascript:history.go(-1)" class="btn btn-default">        
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>

                              
<?php include 'footer.php' ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script type="text/javascript">

$(document).ready(function(){
    document.getElementById('2').style.display = 'none';
    document.getElementById('3').style.display = 'none';
    document.getElementById('4').style.display = 'none';
    
});

function Add_field()
{
    var fild1 =document.getElementById('field').innerHTML="<label>Enter Your Apdcl Consumer ID:</label><input type='number' class='form-control name' name='apdcl_consumer_id1' id='apdcl_consumer_id1'>";
    document.getElementById('1').style.display = 'none';
    document.getElementById('2').style.display = 'block';
}
function Add_field1()
{
    var fild1 =document.getElementById('field1').innerHTML="<label>Enter Your Apdcl Consumer ID:</label><input type='number' class='form-control name' name='apdcl_consumer_id2' id='apdcl_consumer_id2'>";
    document.getElementById('2').style.display = 'none';
    document.getElementById('3').style.display = 'block';
}
function Add_field2()
{
    var fild1 =document.getElementById('field2').innerHTML="<label>Enter Your Apdcl Consumer ID:</label><input type='number' class='form-control name' name='apdcl_consumer_id3' id='apdcl_consumer_id3'>";
    document.getElementById('3').style.display = 'none';
    document.getElementById('4').style.display = 'block';
}
function Add_field3()
{
    var fild1 =document.getElementById('field3').innerHTML="<label>Enter Your Apdcl Consumer ID:</label><input type='number' class='form-control name' name='apdcl_consumer_id4' id='apdcl_consumer_id4'>";
    document.getElementById('1').style.display = 'none';
    document.getElementById('2').style.display = 'none';
    document.getElementById('3').style.display = 'none';
    document.getElementById('4').style.display = 'none';
}

$("#apdcl_connect").validate({
    errorPlacement: function(label, element) {
        label.addClass('arrow');
        label.insertAfter(element);
    },
    wrapper: 'span',

    rules: {
        assessment_id: {
            required: true,
        },
        apdcl_consumer_id: {
            required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id1: {
            required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id2: {
            required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id3: {
            required: true,
            minlength:12, 
            maxlength:12
        },
        apdcl_consumer_id4: {
            required: true,
            minlength:12, 
            maxlength:12
        }


    }
});

    
</script>
