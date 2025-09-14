
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row" style="background-color: white;padding: 1px; padding-bottom: 18px;">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">                            
                    <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Daily Report</h4></div>
                        <div class="form-group col-lg-4">
                            <?php
                                date_default_timezone_set('Asia/Kolkata');
                                $display_date = date('d-m-Y');
                                $date = date('Y-m-d');
                            ?>
                                  <div class="input-group">
                                    <input type="text" name="date" readonly class="form-control" value="<?=$display_date?>">
                                    <input type="hidden" name="date" id="date" readonly class="form-control" value="<?=$date?>">
                                        <span class="input-group-prepend" >
                                            <span class="input-group-text  btn btn-primary "style="background-color:#0d6efd !important;">
                                                <a  class="text-white"  onclick="get()" >Check &nbsp;<i class="fas fa-check text-white"></i></a>
                                            </span>
                                        </span>                                        
                                    </div>

                                    <span id="otp-bar" class="text-success"></span>
                                </div>
                    </div>
                </div>
                <div class="panel panel-default">                            
                        <div class="form-group col-lg-12" id="search_res_div" style="display:none;">
                            <table class="table table-bordered table-striped" id="assmt_list_table">
                            <thead>
                                <tr>
                                <th>Date</th>
                                <th>Total Self Assessment</th>
                                <!-- <th>flag</th> -->

                                <!-- <th class="text-center">Action <?=$record->GeneralFlag?> </th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="assmt_date"></td>
                                    <td id="self_asmt_total"></td>
                                </tr>
                            
                            </tbody>
                            </table>


                            <table class="table table-bordered table-striped" id="assmt_list_table">
                            <thead>
                                <tr>
                                <th>Date</th>
                                <th>Payment Mode</th>
                                <th>No. of Transaction</th>
                                <th>Amount</th>
                                <!-- <th>flag</th> -->

                                <!-- <th class="text-center">Action <?=$record->GeneralFlag?> </th> -->
                                </tr>
                            </thead>
                            <tbody id="pay_record_tbody">
                                
                            
                            </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>

                              
<?php include 'footer.php' ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
<script type="text/javascript">

function get()
{
    $('#pay_record_tbody').html('');
    var date = new Date( $('#date').val());

    $('#search_res_div').css('display','');

    var getYear     = date.getFullYear();
    var getMonth    = date.getMonth();
    var getDay      = date.getDate();

    if(getDay < 10)
            getDay = '0'+getDay;

    var date = getDay + "-" + (getMonth+1) + "-" + getYear;
    
    console.log(date);

    $.ajax({
        type: 'POST',
        url:"<?php echo base_url(); ?>Internal_Reports/get_daily_reports",
        dataType:'JSON',
        data: { date: date},
        success: function (response) {
            $('#assmt_date').html("<label>" + date + "</label>  ");
            $('#pay_date').html("<label>" + date + "</label>  ");
            $('#self_asmt_total').html("<label>" + response.Self_Count + "</label>  ");

            $.each(response.Self_pay_Count, function(i, item) {
                console.log(response.Self_pay_Count[i].PaymentMode);
                $('#pay_record_tbody').append("<tr><td>" + date + "</td><td>" + response.Self_pay_Count[i].PaymentMode + "</td><td>"+ response.Self_pay_Count[i].num_trans + "</td><td>"+ response.Self_pay_Count[i].amount_paid + "</td></tr>");
            });
        
        console.log(response.Self_Count);
        console.log(response.Self_pay_Count);
        
        }
    })
}
</script>
