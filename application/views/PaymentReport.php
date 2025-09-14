<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Payment Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
              <li class="breadcrumb-item active">Payment Report</li>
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
          <div class="card-header"><b> </b> 
          </div>
          <div class="card-body card-block">

              <form class="form-horizontal">
                <div class="card-body">
                  <div class="form-group row">
                    <label for="assmt_month" class="col-sm-2 col-form-label">Select Month </label>
                    <div class="col-sm-3">
                      <select class="form-control" name="assmt_month" id="assmt_month">
                        <option value="April">April</option>
                        <option value="May">May</option>
                        <option value="June">June</option>
                        <option value="July">July</option>
                        <option value="August">August</option>
                        <option value="September">September</option>
                        <option value="October">October</option>
                        <option value="November">November</option>
                        <option value="December">December</option>
                      </select>
                    </div>

                    
                    <div class="col-sm-2">
                      <button type="button" class="btn btn-info" onclick="getMonthReport()">Get Report</button>
                    </div>

                  </div>
                  
                </div>
               
              </form>
            
          </div>
        </div>
      </div>
  </div>

  <span id="report_res_span">
<div class="row">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header"><b> Date : <?=$record_date?> </b> 
        </div>
        <div class="card-body card-block">

            <div class="row">
              <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box">
                  <span class="info-box-icon bg-info"><i class="far fa-envelope"></i></span>


                  <?php 

                  $t_payment_cash=0;
                  $t_payment_online=0;
                  $t_payment=0;

                  $t_payment_cash_nos=0;
                  $t_payment_online_nos=0;

                  if(!empty($payment_record))
                  {
                    foreach($payment_record as $record)
                    {

                      if($record->PaymentMode=='Cash'){
                        $t_payment_cash=$record->TotAmountPaid;
                        $t_payment_cash_nos=$record->trans_nos;
                      }

                      if($record->PaymentMode=='Online'){
                        $t_payment_online=$record->TotBillAmtPay;
                        $t_payment_online_nos=$record->trans_nos;
                      }

                    }

                    $t_payment=$t_payment_cash+$t_payment_online;

                  }


                  ?>

                  <div class="info-box-content">
                    <span class="info-box-text">Total-Payment</span>
                    <span class="info-box-number">Transactions: <?=$total_no_payment?></span>
                    <span class="info-box-number">Amount : <?=$t_payment?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
              <!-- /.col -->
              <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box">
                  <span class="info-box-icon bg-success"><i class="far fa-flag"></i></span>

                  <div class="info-box-content">
                    <span class="info-box-text">Cash</span>
                    <span class="info-box-number">Transactions: <?=$t_payment_cash_nos?></span>
                    <span class="info-box-number">Amount : <?=$t_payment_cash?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>


              <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box">
                  <span class="info-box-icon bg-success"><i class="far fa-flag"></i></span>

                  <div class="info-box-content">
                    <span class="info-box-text">Online</span>
                    <span class="info-box-number">Transactions: <?=$t_payment_online_nos?></span>
                    <span class="info-box-number">Amount : <?=$t_payment_online?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>


             
            </div>
          
        </div>
      </div>
    </div>
</div>

<!-- <div class="row">
    <div class="col-md-12 col-sm-12">
      
      <div class="card">
        <div class="card-header"> Date : <?=$record_date?> 
        </div>
        <div class="card-body card-block">

          <table class="table table-bordered table-striped " id="allPaymentRecord_table">
             <thead>
               <tr>
                 <th>Sl No</th>
                 <th>AssessmentKey / Ref No</th>
                 <th>Holding No</th>
                 <th>OwnerName</th>
                 <th>Amount Paid</th>
                 
               </tr>
             </thead>
             <tbody>
               <?php
                 if(!empty($assmt_records))
                 {
                  $i=1;
                   foreach($assmt_records as $record)
                   { ?>
                     <tr>
                       <td><?=$i++;?></td>       
                       <td>
                        <?php 
                        if($record->GeneralFlag=='SELF' || $record->GeneralFlag=='SRO'){
                          echo $record->ref_no; 
                        }
                        else{
                          echo $record->AssessmentKey; 
                        }
                        

                        ?>                          
                       </td>       
                       <td>
                        <?php 
                        if($record->GeneralFlag=='SELF' || $record->GeneralFlag=='SRO'){
                          echo 'NA';
                        }
                        else{
                          echo $record->HoldingNo; 
                        } ?>                         
                        </td> 
                       <td><?php echo $record->OwnerName ?></td>
                       <td>

                        <?php 
                        if($record->GeneralFlag=='SELF' || $record->GeneralFlag=='SRA'){
                           echo $record->TotBillAmtPay; 
                        }
                        else{
                          echo $record->TotAmountPaid; 
                        } ?>
                          
                        </td>
                     
                    
                      
                     </tr>
                   <?php }
                 } ?>
             </tbody>
           </table>
          
        </div>
      </div>
    </div>
</div> -->
</span>
</section>

<?php include 'includes/footer.php' ?>

<script>
   $("#allPaymentRecord_table").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
  </script>

  <script>
     $("#allAssmtRecord_table").DataTable({
        "responsive": true,
        "autoWidth": false,
      });

     //Date range picker
     $('#asmt_date_to').datepicker();


     function getMonthReport(){

      var month=$('#assmt_month').val();

      $.ajax({
        url:"<?php echo base_url(); ?>AdminReportsController/paymentsReportsMonthly",
        method: "POST",
        data:{month: month},
        success: function(data)
        {
          // console.log(data);
          $("#report_res_span").html(data);

          $("#allPaymentRecord_table").DataTable({
             "responsive": true,
             "autoWidth": false,
           });

        }
      })

     }




    </script>


