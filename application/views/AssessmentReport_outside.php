
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Assessment Report</h4></div>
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

    <div style="margin-top: 20px;"></div>


    <span id="report_res_span">
    <div class="row">
        <div class="col-md-12 col-sm-12">
          <!-- Default card -->
          <div class="card">
            <div class="card-header"><b> Date : <?=date('d-m-Y')?> </b> 
            </div>
            <div class="card-body card-block">

                <div class="row">
                  <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                      <span class="info-box-icon bg-info"><i class="far fa-envelope"></i></span>

                      <div class="info-box-content">
                        <span class="info-box-text">Total-Assessment</span>
                        <span class="info-box-number"><?=$total_assmt?></span>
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
                        <span class="info-box-text">Self-Assessment</span>
                        <span class="info-box-number"><?=$total_self_assmt?></span>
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

    <div class="row">
        <div class="col-md-12 col-sm-12">
          <!-- Default card -->
          <div class="card">
            <div class="card-header"> Date : <?=date('d-m-Y')?> 
            </div>
            <div class="card-body card-block">

              <table class="table table-bordered table-striped" id="allAssmtRecord_table">
                 <thead>
                   <tr>
                     <th>Sl No</th>
                     <th>AssessmentKey / Ref No</th>
                     <th>Holding No</th>
                     <th>OwnerName</th>
                     <th>Location</th>
                     <th>Zone</th>
                     <th>Date of Assessment</th>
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
                            if($record->GeneralFlag=='SELF'){
                              echo $record->ref_no; 
                            }
                            else{
                              echo $record->AssessmentKey; 
                            }
                            

                            ?>                          
                           </td>       
                           <td>
                            <?php 
                            if($record->GeneralFlag=='SELF'){
                              echo 'NA';
                            }
                            else{
                              echo $record->HoldingNo; 
                            } ?>                         
                            </td> 
                           <td><?php echo $record->OwnerName ?></td>
                           
                           <td><?php echo $record->LocationName ?></td>
                           <td><?php echo $record->Zone ?></td>
                           <td><?php echo date("d-m-Y", strtotime($record->DateOfAssessment)); ?></td>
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
    </span>
</div>

                              
<?php include 'footer.php' ?>

<script>
   $("#allAssmtRecord_table").DataTable({
      "responsive": true,
      "autoWidth": false,
    });

   //Date range picker
  // $('#asmt_date_to').datepicker();


   function getMonthReport(){

    var month=$('#assmt_month').val();

    $.ajax({
      url:"<?php echo base_url(); ?>AdminReportsController/assessementsReportsMonthly",
      method: "POST",
      data:{month: month},
      success: function(data)
      {
        // console.log(data);
        $("#report_res_span").html(data);

        $("#allAssmtRecord_table").DataTable({
           "responsive": true,
           "autoWidth": false,
         });

      }
    })

   }




  </script>