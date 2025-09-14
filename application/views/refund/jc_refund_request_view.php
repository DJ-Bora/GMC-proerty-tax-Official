<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Refund Request</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Refund Request</li>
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

          <table class="table table-bordered table-striped" id="assmt_list_table">
             <thead>
               <tr>
                  <th></th>
                 <th>Name</th>
                 <th>Email</th>
                 <th>Payment Mode</th>
                 <th>Amount</th>
                 <th>Status</th>

                 <th class="text-center">Action</th>
               </tr>
             </thead>
             <tbody>
               <?php
               $i = 0;
                 if(!empty($refund_list))
                 {
                   foreach($refund_list as $record)
                   { ?>
                      <tr>
                        <th><input class="checkSA" type="checkbox" name="checkSA[]" id="<?=$record->txn_referece_no?>" onchange='fnAllChecked("<?=$record->AssessmentKey?>")'></th>
                        <th><?php echo $record->name ?></th>       
                        <td><?php echo $record->email ?></td>       
                        <td><?php echo $record->payment_mode ?></td>       
                        <td><?php echo $record->amount ?></td>
                        <td><?php 
                          if($record->status=='1'){
                            echo 'Forwarded';
                          }  

                          elseif($record->status=='2'){
                            echo 'Rejected';
                          }

                          elseif($record->status=='3'){
                            echo 'Approved';
                          }
                          
                          else{
                            echo 'Under Process';
                          }

                        ?></td>
                    
                      
                        <td><a href="<?php echo base_url('Refund_Request_Controller/jc_refund_request_details/'.$record->txn_referece_no);?>">View</td>                          
                      </tr>
                   <?php 
                   $i++;}
                 } ?>
             </tbody>
          </table>
        </div>
      </div>
    </div>
</div>
</section>

<?php include 'includes/footer.php' ?>

<script>
  $("#assmt_list_table").DataTable({
    "responsive": true,
    "autoWidth": false,
  });

  var count = 0;
  var total = 25; 
  const idArray = [];

  function fnAllChecked(assmntKey)
  {
    console.log(assmntKey);

    var isChecked = $('#'+assmntKey+'').prop('checked');

    console.log(isChecked);

    if(isChecked == true){
      //Push holding no. into array and increment counter
      idArray.push(assmntKey);
      $('#bulkSubmit').val(idArray);
      count +=1;
    }
    else if(isChecked == false){
      //remove holding no. from array and decrement counter
      idArray.splice(idArray.indexOf(assmntKey), 1)
      $('#bulkSubmit').val(idArray);
      count -=1;
    }

    console.log(count);     
    console.log(idArray);

    //Disable All Checkboxes
    if (count >= total){
      idArray.forEach(element => {
        // $('input[id!="'+element+'"]').prop('disabled', true);
        $('input[id!="'+element+'"]').prop('disabled', true);
        // $('#submitBtn1').prop('disabled', false);
        // $('#submitBtn2').prop('disabled', false);
        $('input[id^="submitBtn"]').prop('disabled', false);
      });
    }

    //Re-enable remaining Checkboxes
    else if(count < total ) {
      idArray.forEach(element => {
        $('input[id!="'+element+'"]').prop('disabled', false);
      });
    }

    //Re-enable Selected Checkboxes
    idArray.forEach(element => {
      $('input[id="'+element+'"]').prop('disabled', false);
    });
  }
    
</script>

<script src="<?php echo STYLE_URL;?>assets/plugins/toastr/toastr.min.js"></script>
<script>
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