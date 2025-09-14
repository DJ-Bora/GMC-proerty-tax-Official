<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header') ?>

<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; ">
                    <h4>Assessment Details</h4>
                </div>

                <h2 class="badge badge-danger" style="font-size: 25px;"><?=$msg?></h2>
                <table class="table table-bordered table-striped" id="assmt_list_table">
                    <thead>
                        <tr>
                            <th>AssessmentKey</th>
                            <th>Holding No</th>
                            <th>Owner Name</th>
                            <th>Guardian Name</th>
                            <th>Address</th>
                            <th>Mobile No.</th>
                            <!-- <th>flag</th> -->

                            <!-- <th class="text-center">Action <?=$record->GeneralFlag?> </th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(!empty($assmt_list)){
                            foreach ($assmt_list as $record) { 
                                if($record->GeneralFlag != "SRR" && $record->GeneralFlag != "SELF" && $record->GeneralFlag != "SRO") {?>
                                <tr>
                                    <td><?php echo $record->AssessmentKey  ?></td>
                                    <td><?php echo $record->HoldingNo ?></td>
                                    <td><?php echo $record->OwnerName ?></td>
                                    <td><?php echo $record->FathersName ?></td>
                                    <td><?php echo $record->PresentAddress ?></td>
                                    <td><?php echo $record->MobileNo1 ?></td>
                                    <!-- <td><?php echo $record->GeneralFlag ?></td> -->
                                </tr>
                        <?php }  ?>

                        <?php 
                        
                        } 
                
                        } 
                    ?>
                        <?php 
                        if(!empty($mutation_list)){
                            foreach ($mutation_list as $mrecord) { ?>
                                <tr>
                                    <td><?php echo $mrecord->AssessmentKey  ?></td>
                                    <td><?php echo $mrecord->HoldingNo ?></td>
                                    <td><?php echo $mrecord->OwnerName ?></td>
                                    <td><?php echo $mrecord->FatherName ?></td>
                                    <td><?php echo $mrecord->PresentAddress ?></td>
                                    <td><?php echo $mrecord->MobileNo1 ?></td>
                                    <!-- <td><?php echo $mrecord->GeneralFlag ?></td> -->
                                </tr>

                        <?php 
                        
                        } 
                
                        } 
                    ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>


<?php include viewPath('includes/footer') ?>

<script>
$("#assmt_list_table").DataTable({
    "responsive": true,
    "autoWidth": false,
});
</script>