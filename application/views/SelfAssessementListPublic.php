
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <!-- <div class="row">
      <div class="col-md-12">
        <p class="text-center MT10" style="padding-top: 8px;">
          <img src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.png" />
        <h3 class="text-center" style="color: #fff;">Guwahati Municipal
          Corporation</h3>
      </div>
        </div> -->
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
            <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Assessment Details</h4></div>


            <table class="table table-bordered table-striped" id="assmt_list_table">
               <thead>
                 <tr>
                   <th>AssessmentKey</th>
                   <th>Holding No</th>
                   <th>OwnerName</th>

                   <!-- <th class="text-center">Action <?=$record->GeneralFlag?> </th> -->
                 </tr>
               </thead>
               <tbody>
                 <?php
                   if(!empty($assmt_list))
                   {
                     foreach($assmt_list as $record)
                     { if($record->GeneralFlag =='SRA')
                        {?>
                       <tr>
                         <th><?php echo $record->AssessmentKey ?></th>       
                         <td><?php echo $record->HoldingNo ?></td>       
                         <!-- <td><?php echo $record->variety ?></td> -->
                         <td><?php echo $record->OwnerName ?></td>
                      
                        
                         <!-- <td><a href="<?php echo base_url('Selfassesment/selfAssesmentDetailsPub/'.$record->AssessmentKey);?>">View</td>                           -->
                       </tr>
                     <?php }}
                   } ?>
               </tbody>
             </table>
          
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>

<script>
  $("#assmt_list_table").DataTable({
    "responsive": true,
    "autoWidth": false,
  });
</script>
