<div class="row">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header"><b>  </b> 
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

<div class="row" style="display: none;">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header"> 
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
                 <!-- <th>&nbsp;</th> -->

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
                      <!--  <td>View</td> -->
                    
                      
                     </tr>
                   <?php }
                 } ?>
             </tbody>
           </table>
          
        </div>
      </div>
    </div>
</div>



