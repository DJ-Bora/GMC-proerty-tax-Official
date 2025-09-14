<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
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
                            <!-- <th>Mobile No.</th> -->
                            <!-- <th>flag</th> -->

                            <!-- <th class="text-center">Action <?=$record->GeneralFlag?> </th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                          if(!empty($assmt_list)){
                            if($assmt_list->GeneralFlag != "SRR" && $assmt_list->GeneralFlag != "SELF" && $assmt_list->GeneralFlag != "SRO") {?>
                        <tr>
                            <td><?php echo $assmt_list->AssessmentKey  ?></td>
                            <td><?php echo $assmt_list->HoldingNo ?></td>
                            <td><?php echo $assmt_list->OwnerName ?></td>
                            <td><?php echo $assmt_list->FathersName ?></td>
                            <td><?php echo $assess_list->PresentAddress ?></td>
                            <!-- <td><?php echo $assmt_list->MobileNo1 ?></td> -->
                            <!-- <td><?php echo $assmt_list->GeneralFlag ?></td> -->
                        </tr>
                        <?php 
                        } 
                      }
                      if(!empty($mutation_list)){
                    ?>
                        <tr>
                            <td><?php echo $mutation_list->AssessmentKey  ?></td>
                            <td><?php echo $mutation_list->HoldingNo ?></td>
                            <td><?php echo $mutation_list->OwnerName ?></td>
                            <td><?php echo $mutation_list->FatherName ?></td>
                            <td><?php echo $assess_list->PresentAddress ?></td>
                            <!-- <td><?php echo $mutation_list->MobileNo1 ?></td> -->
                            <!-- <td><?php echo $mutation_list->GeneralFlag ?></td> -->
                        </tr>
                        <?php 
                        } 
                        if(!empty($old_assmt_list)){
                          if($assmt_list->GeneralFlag != "SRR" && $assmt_list->GeneralFlag != "SELF" && $assmt_list->GeneralFlag != "SRO") {?>
                        <tr>
                            <td><?php echo $old_assmt_list->AssessmentKey  ?></td>
                            <td><?php echo $old_assmt_list->HoldingNo ?></td>
                            <td><?php echo $old_assmt_list->OwnerName ?></td>
                            <td><?php echo $old_assmt_list->FatherName ?></td>
                            <td><?php echo $old_assmt_list->PresentAddress ?></td>
                            <!-- <td><?php echo $old_assmt_list->MobileNo1 ?></td> -->
                            <!-- <td><?php echo $old_assmt_list->GeneralFlag ?></td> -->
                        </tr>

                        <?php 
                        } 
                      }
                        if(!empty($old_mutation_list)){
                        ?>
                        <tr>
                            <td><?php echo $old_mutation_list->AssessmentKey  ?></td>
                            <td><?php echo $old_mutation_list->HoldingNo ?></td>
                            <td><?php echo $old_mutation_list->OwnerName ?></td>
                            <td><?php echo $old_mutation_list->FatherName ?></td>
                            <td><?php echo $old_mutation_list->PresentAddress ?></td>
                            <!-- <td><?php echo $old_mutation_list->MobileNo1 ?></td> -->
                            <!-- <td><?php echo $old_mutation_list->GeneralFlag ?></td> -->
                        </tr>
                        <?php
                        }
                        ?>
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