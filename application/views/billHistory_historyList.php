
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default" style="padding:10px;">                            
                <div class="panel-heading"><h4>Bill History</h4></div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <hr>
                            
                                <!-- Assessment Key -->
                                <div class="row">
                                    <div class="form-group col-lg-4">
                                        <h5>Assessment Key: <b><?= $assmnt_key ?></b></h5> 
                                    </div>
                                </div>
                                
                                    
                                <?php foreach ($historyDetails as $row): ?>
                                    
                                    <table class="table table-condensed text-center table-bordered" style="border: 1.5px black dashed;">
                                        <tr>
                                            <th colspan="6" style="background-color:#E8E8E8;"><?php echo wordwrap($row->FinancialYear , 4 , '-' , true ) ?></th>
                                        </tr>
                                        <tr>
                                            <th>Bill No.</th>
                                            <th>Pay By Date</th>
                                            <th>Previous Arrear Amount</th>
                                            <th>Total Bill Amount </th>
                                            <!-- <th>Status</th> -->
                                            <!-- <th>View/ Print Bill</th>
                                            <th>Receipt</th> -->
                                            <!-- <th>Download Bill</th> -->
                                            <th>Money Receipt</th>
                                        </tr>
                                        <tr>
                                            <td><?php echo $row->BillNumber ?></td>
                                            <td><?php echo $row->Q4PayByDate ?></td>
                                            <td><?php echo $row->ArrearAmount ?></td>
                                            <td><?php echo $row->TotalBillAmount ?></td>
                                            <!-- <td><?php echo $row->q1_pay_status ?></td> -->
                                            <!-- <td>View</td>
                                            <td></td> -->
                                            <!-- <td>
                                                <button type="submit" style="border:none;background:none;">
                                                    <i class="fas fa-file-pdf text-danger" data-toggle="tooltip" data-placement="top" title="Download Bill"></i>
                                                </button>
                                            </td> -->
                                            <td>
                                                <form name="bill_form" target="_blank"action="<?php echo base_url('BillHistory/generatePDF');?>" method="post">
                                                    <div style="display:none;">
                                                        <input type="text" name="assmnt_key" value="<?= $row->AssessmentKey ?>">
                                                        <input type="text" name="bill_No" value="<?= $row->BillNumber ?>">
                                                    </div>
                                                    <?php if($row->pdf_download){?>
                                                    <button type="submit" style="border:none;background:none;">
                                                        <i class="fas fa-file-pdf text-danger" data-toggle="tooltip" data-placement="top" title="Download Money Receipt"></i>
                                                    </button>
                                                    <?php }?>
                                                </form>
                                            </td>
                                        </tr>
                                    </table>
                                    <br>           
                                <?php endforeach ?>
                                
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>




              
<?php include 'footer.php' ?>
