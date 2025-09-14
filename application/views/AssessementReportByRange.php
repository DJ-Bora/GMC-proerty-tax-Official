<div class="row">
    <div class="col-md-12 col-sm-12">
      <!-- Default card -->
      <div class="card">
        <div class="card-header"><b> </b> 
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
        <div class="card-header">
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
