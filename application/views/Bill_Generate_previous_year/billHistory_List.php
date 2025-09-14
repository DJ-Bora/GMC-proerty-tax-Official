<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('header'); ?>
<div class="container">
    <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default" style="padding:10px;">
                <div class="panel-heading">
                    <h4>Bill History</h4>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <hr>

                            <!-- Assessment Key -->
                            <div class="row">
                                <div class="form-group col-lg-4">
                                    <h5>Assessment Key: <b><?= $assmnt_key ?></b></h5>
                                    <input type="hidden" id="assmnt_key" value="<?=$assmnt_key?>">
                                </div>
                                <div class="form-group col-lg-8">
                                    <h5>Generate Bill For:
                                        <div class="input-group">
                                            <select class="col-sm-4 form-control ms-4" name="financial_year" id="financial_year">
                                                <option selected disabled>SELECT</option>
                                                <option value="201920">Financial Year 2019-20</option>
                                                <option value="202021">Financial Year 2020-21</option>
                                                <option value="202122">Financial Year 2021-22</option>
                                                <option value="202223">Financial Year 2022-23</option>
                                            </select>
                                            <span class="input-group-prepend">
                                                <span class="input-group-text  btn btn-primary "
                                                    style="background-color:#0d6efd !important;">
                                                    <a class="text-white" onclick="Generate()">Generate</a>
                                                </span>
                                            </span>
                                        </div>
                                        <span id="msg"></span>
                                    </h5>
                                </div>

                            </div>


                            <?php foreach ($historyDetails as $row): ?>

                            <table class="table table-condensed text-center table-bordered"
                                style="border: 1.5px black dashed;">
                                <tr>
                                    <th colspan="6" style="background-color:#E8E8E8;">
                                        <?php echo wordwrap($row->FinancialYear , 4 , '-' , true ) ?></th>
                                </tr>
                                <tr>
                                    <th>Bill No.</th>
                                    <th>Pay By Date</th>
                                    <th>Previous Arrear Amount</th>
                                    <th>Total Bill Amount </th>
                                    <th>Money Receipt</th>
                                </tr>
                                <tr>
                                    <td><?php echo $row->BillNumber ?></td>
                                    <td><?php echo $row->Q4PayByDate ?></td>
                                    <td><?php echo $row->ArrearAmount ?></td>
                                    <td><?php echo $row->TotalBillAmount ?></td>
                                    <!-- <td><?php echo $row->q1_pay_status ?></td> -->
                                    <td>
                                        <form name="bill_form" target="_blank"
                                            action="<?php echo base_url('BillHistory/generatePDF');?>" method="post">
                                            <div style="display:none;">
                                                <input type="text" name="assmnt_key" value="<?= $row->AssessmentKey ?>">
                                                <input type="text" name="bill_No" value="<?= $row->BillNumber ?>">
                                            </div>
                                            <?php if($row->pdf_download){?>
                                            <button type="submit" style="border:none;background:none;">
                                                <i class="fas fa-file-pdf text-danger" data-toggle="tooltip"
                                                    data-placement="top" title="Download Money Receipt"></i>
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


<?php include viewPath('footer'); ?>

<script>
    function Generate()
    {
        setTimeout(function(){
            $('#msg').empty()
            // window.location.reload();
        }, 3000);

        var assmnt_key = $('#assmnt_key').val();
        var financialyear = $('#financial_year').val();
        $('#msg').empty().html("<label style='color:red'>Please Select the Financial Year</label>");
        
        if(financialyear != null)
        {
            console.log(assmnt_key);
            console.log(financialyear);
            $.ajax({
                type: "POST",
                url: "<?php echo base_url();?>BillGenerate_previous_year_Controller/check_and_create",
                dataType: "json",
                data: { assmnt_key: assmnt_key, financialyear:financialyear },                     
                success: function(response){
                    console.log(response.flag);
                    if(response.flag == true){
                        $('#msg').empty().html("<label style='color:red'>"+response.msg+"</label>");
                    }
                    else
                    {
                        $('#msg').empty().html("<label style='color:green'>"+response.msg+"</label>");
                        // setTimeout(function(){
                        //     window.location.reload();
                        // }, 3000);
                    }
                }
            });
        }
        else{
            
            console.log('Please select financial year');
        }
    }
</script>