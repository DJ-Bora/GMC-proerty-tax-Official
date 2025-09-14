<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include viewPath('includes/header'); ?>

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Operator Bill Payment</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo url('/') ?>"><?php echo lang('home') ?></a></li>
                    <li class="breadcrumb-item active">Operator Bill Payment</li>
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
                <div class="card-header">
                    <h3 class="card-title">Bill Details</h3>
                </div>
                <div class="card-body card-block">
                    <form name="bill_form" action="<?php echo base_url('OperatorPaymentController/OnlineBillDeskPayment'); ?>" method="post">
                            <div class="row">
                                <div class="form-group col-lg-4">
                                    <label> Bill No. : </label>
                                    <input type="text" name="bill_no" readonly class="form-control" maxlength="16"
                                        value="<?=$bill->BillNumber?>" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-lg-4">
                                    <label>Assessment key : </label>
                                    <input type="text" name="assessment_id" readonly class="form-control"
                                        value="<?=$bill->AssessmentKey?>" />
                                </div>
                                <div class="form-group col-lg-4">
                                    <label>Owner Name  : </label> 
                                        <input type="text" name="ownername" readonly class="form-control" value="<?=$name?>"/>
                                </div>
                                <div class="form-group col-lg-4">
                                    <label>Father Name  : </label> 
                                        <input type="text" name="ownername" readonly class="form-control" value="<?=$fname?>"/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" align="center">
                                    <div class="form-group">
                                        <table class="table table-striped table-bordered table-hover">
                                            <!-- HEADERS -->
                                            <tr>
                                                <th><input type="checkbox" name="allQtrs" onclick="fnAllChecked()"
                                                        value='1' id="6"></td>
                                                <th>Quarter</th>
                                                <th>Quarter Bill Amount</th>
                                                <th>Pay By Date</th>
                                                <th>Status</th>
                                            </tr>

                                            <!-- ARREAR -->
                                            <tr>
                                                <td>
                                                    <?php if($bill->arrear_bill_amount > 0){?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        onclick="ArrearsClicked()" value="5" id="5">
                                                    <?php
                                        }
                                        ?>
                                                    <!-- <input type="checkbox" name="quaterSelect" class="checkbox" onclick="ArrearsClicked()" value="5" id="5"> -->
                                                </td>
                                                <td>Arrear</td>
                                                <td>
                                                    <?=$bill->ArrearAmount?> (Previous Arrear)
                                                    <input type="hidden" name="arrearAmt"
                                                        value='<?=$bill->arrear_bill_amount?>'>
                                                    <input type="hidden" name="arrearAmtPristine"
                                                        value='<?=$bill->arrear_bill_amount?>'>
                                                </td>
                                                <td></td>
                                                <td><?=$bill->arrear_status_text?></td>
                                            </tr>

                                            <!-- Q1 -->
                                            <tr>
                                                <td>
                                                    <?php if($bill->q1_bill_amount == 0){?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="1" id="1" onclick="qtr1Clicked()" checked hidden>
                                                    <?php } else{ ?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="1" id="1" onclick="qtr1Clicked()">
                                                    <?php } ?>
                                                </td>
                                                <td>1</td>
                                                <td>
                                                    <?=$bill->Q1BillAmount?>

                                                    <input type="hidden" name="Q1Amt"
                                                        value="<?=$bill->q1_bill_amount?>">
                                                    <input type="hidden" name="Q1AmtPristine"
                                                        value="<?=$bill->q1_bill_amount?>">
                                                    <input type="hidden" name="Q1PaidDate"
                                                        value="<?=$bill->Q1PayByDate?>">

                                                </td>
                                                <td><?=$bill->Q1PayByDate?></td>
                                                <td><?=$bill->q1_Status_text?></td>
                                            </tr>

                                            <!-- Q2 -->
                                            <tr>
                                                <td>
                                                    <?php if($bill->q2_bill_amount == 0){?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="2" id="2" onclick="qtr2Clicked()" checked hidden>
                                                    <?php } else{ ?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="2" id="2" onclick="qtr2Clicked()">
                                                    <?php } ?>
                                                </td>
                                                <td>2</td>
                                                <td>
                                                    <?=$bill->Q2BillAmount?>

                                                    <input type="hidden" name="Q2Amt"
                                                        value="<?=$bill->q2_bill_amount?>">
                                                    <input type="hidden" name="Q2AmtPristine"
                                                        value="<?=$bill->q2_bill_amount?>">
                                                    <input type="hidden" name="Q2PaidDate"
                                                        value="<?=$bill->Q2PayByDate?>">

                                                </td>
                                                <td><?=$bill->Q2PayByDate?></td>
                                                <td><?=$bill->q2_Status_text?></td>
                                            </tr>

                                            <!-- Q3 -->
                                            <tr>
                                                <td>
                                                    <?php if($bill->q3_bill_amount == 0){?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="3" id="3" onclick="qtr3Clicked()" checked hidden>
                                                    <?php } else{ ?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="3" id="3" onclick="qtr3Clicked()">
                                                    <?php } ?>
                                                </td>
                                                <td>3</td>
                                                <td>
                                                    <?=$bill->Q3BillAmount?>

                                                    <input type="hidden" name="Q3Amt"
                                                        value="<?=$bill->q3_bill_amount?>">
                                                    <input type="hidden" name="Q3AmtPristine"
                                                        value="<?=$bill->q3_bill_amount?>">
                                                    <input type="hidden" name="Q3PaidDate"
                                                        value="<?=$bill->Q3PayByDate?>">

                                                </td>
                                                <td><?=$bill->Q3PayByDate?></td>
                                                <td><?=$bill->q3_Status_text?></td>
                                            </tr>

                                            <!-- Q4 -->
                                            <tr>
                                                <td>
                                                    <?php if($bill->q4_bill_amount == 0){?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="4" id="4" onclick="qtr4Clicked()" checked hidden>
                                                    <?php } else{ ?>
                                                    <input type="checkbox" name="quaterSelect" class="checkbox"
                                                        value="4" id="4" onclick="qtr4Clicked()">
                                                    <?php } ?>
                                                </td>
                                                <td>4</td>
                                                <td>
                                                    <?=$bill->Q4BillAmount?>

                                                    <input type="hidden" name="Q4Amt"
                                                        value="<?=$bill->q4_bill_amount?>">
                                                    <input type="hidden" name="Q4AmtPristine"
                                                        value="<?=$bill->q4_bill_amount?>">
                                                    <input type="hidden" name="Q4PaidDate"
                                                        value="<?=$bill->Q4PayByDate?>">

                                                </td>
                                                <td><?=$bill->Q4PayByDate?></td>
                                                <td><?=$bill->q4_Status_text?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"><b>Total Bill Amount :
                                                <?=$bill->TotalBillAmount?></b></label>
                                        (inc. Previous Arrear Amount)
                                        <input type="hidden" name="totalBillAmount" value="">
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="display: none">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"> Penalty : <?=$bill->TotalPenaltyAmount?></label>
                                        <input type="hidden" value="0.00" name="setPenalty" id="penalty">
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Previous paid penalty:
                                            <?=$bill->TotalPenaltyAmount?></label>
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="display: none">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Previous Paid Bill Amount :
                                            <?=$bill->TotalPenaltyAmount?></label>
                                    </div>
                                </div>
                            </div>
                            <h4 class="form-section" style="color: #2a75bb;border-bottom: 3px dashed rgb(94 94 94);">
                                Payment Details</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Arrear Amount : </label>
                                        <input type="text" name="arrearAmount" readonly value="0.00"
                                            class="form-control">
                                        <!--  Male:<input type="radio" name="gender" value="M" class="form-control" >Female:<input type="radio" name="gender" value="F" class="form-control"  >
                         -->
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!--/span-->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label"> Penalty Amount :</label>

                                        <input type="text" name="penaltyAmountRO" readonly value="0.00"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!--/span-->
                                <div class="col-md-4 ">
                                    <div class="form-group">

                                        <label class="control-label">selected Quarter(s) Amount :<span
                                                style="color: #F00">*</span></label>
                                        <input type="text" name="quarterAmount" readonly value="0.00"
                                            class="form-control">

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Total Amount : <span
                                                style="color: #F00">*</span></label>
                                        <input type="text" name="amount" readonly value="0.00" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 MT12">

                                <?php if($bill->Q4AmountPaid > 0){?>
                                    <input type="button" value="Pay Now" class="btn text-white " onclick="alreadyDone()" style="background-color: #2a75bb;">
                                <?php } else{ ?>
                                    <input type="submit" value="Pay Now" class="btn text-white" onclick="fnValidate()" style="background-color: #2a75bb;">
                                <?php } ?>


                                    <!-- <input type="submit" value="Pay Now" class="btn " onclick="fnValidate()" style="background-color: #2a75bb;"> -->
                                    <input type="button" value="Back" class="btn btn-default"
                                        onclick="javascript:history.go(-1)">
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    fnDisableQuarters();
});

function alreadyDone(){
    alert('All Quarters Paid');
}

function fnAllChecked() {
    // alert('zjdhs');
    var x;



    if (document.getElementById('5') != null)
        x = 0; // when arrears are there
    if (document.getElementById('5') == null && document.getElementById('1') != null)
        x = 1;
    if (document.getElementById('5') == null && document.getElementById('1') == null && document.getElementById('2') !=
        null)
        x = 2;
    if (document.getElementById('5') == null && document.getElementById('1') == null && document.getElementById('2') ==
        null && document.getElementById('3') != null)
        x = 3;
    if (document.getElementById('5') == null && document.getElementById('1') == null && document.getElementById('2') ==
        null && document.getElementById('3') == null && document.getElementById('4') != null)
        x = 4;

    //  alert("x value =" +x);



    switch (x) {
        case 0:
            if (document.getElementById('6') != null) {
                // alert('dsgh')
                if (document.getElementById('6').checked) {
                    document.getElementById('5').disabled = false;
                    document.getElementById('4').disabled = false;
                    document.getElementById('3').disabled = false;
                    document.getElementById('2').disabled = false;
                    document.getElementById('1').disabled = false;

                    document.getElementById('5').checked = true;
                    document.getElementById('4').checked = true;
                    document.getElementById('3').checked = true;
                    document.getElementById('2').checked = true;
                    document.getElementById('1').checked = true;

                    document.bill_form.arrearAmt.value = document.bill_form.arrearAmtPristine.value;
                    document.bill_form.Q1Amt.value = document.bill_form.Q1AmtPristine.value;
                    document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                    document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                    document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;

                    arrAmt = Math.round((document.bill_form.arrearAmtPristine.value), 2);
                    // var preArrAmt = Math.round((document.bill_form.preArrearAmt.value),2);
                    q1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
                    q2Amt = Math.round((document.bill_form.Q2AmtPristine.value), 2);
                    q3Amt = Math.round((document.bill_form.Q3AmtPristine.value), 2);
                    q4Amt = Math.round((document.bill_form.Q4AmtPristine.value), 2);

                    // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);


                    // alert(arrAmt);
                    qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt);
                    qtrAmt = Math.round((qtrAmt), 2);

                    // arrearPaidDate = document.bill_form.arrearPaidDate.value ;
                    // var strshortened = arrearPaidDate.slice(0,4);
                    var penaltyAmount = 0;

                    var aPenalty = ((1 / 10) * arrAmt);

                    var roundedNumberPenalty = Math.round(Math.round(aPenalty, 0), 2);
                    document.bill_form.setPenalty.value = roundedNumberPenalty;
                    var getPenaltyValue = Math.round((document.bill_form.setPenalty.value), 2);
                    totalAmount = parseFloat(qtrAmt) + parseFloat(arrAmt) + parseFloat(getPenaltyValue);
                    totAmt1 = Math.round((totalAmount), 2);
                    document.bill_form.amount.value = totAmt1;
                    document.getElementById('penalty').innerHTML = roundedNumberPenalty;
                    document.bill_form.penaltyAmountRO.value = roundedNumberPenalty;

                    document.bill_form.arrearAmount.value = arrAmt;
                    document.bill_form.quarterAmount.value = qtrAmt;


                } else {
                    document.getElementById('5').disabled = false;
                    document.getElementById('4').disabled = true;
                    document.getElementById('3').disabled = true;
                    document.getElementById('2').disabled = true;
                    document.getElementById('1').disabled = true;

                    document.getElementById('5').checked = false;
                    document.getElementById('4').checked = false;
                    document.getElementById('3').checked = false;
                    document.getElementById('2').checked = false;
                    document.getElementById('1').checked = false;

                    document.bill_form.arrearAmt.value = "0.00";
                    document.bill_form.Q1Amt.value = "0.00";
                    document.bill_form.Q2Amt.value = "0.00";
                    document.bill_form.Q3Amt.value = "0.00";
                    document.bill_form.Q4Amt.value = "0.00";

                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = "0.00";
                    document.bill_form.amount.value = "0.00";
                    document.getElementById('penalty').innerHTML = '0.00';
                    document.bill_form.penaltyAmountRO.value = "0.00";

                }
            }
            break;


        case 1:
            if (document.getElementById('6') != null) {
                if (document.getElementById('6').checked) // when no arrears
                {
                    document.getElementById('4').disabled = false;
                    document.getElementById('3').disabled = false;
                    document.getElementById('2').disabled = false;
                    document.getElementById('1').disabled = false;


                    document.getElementById('4').checked = true;
                    document.getElementById('3').checked = true;
                    document.getElementById('2').checked = true;
                    document.getElementById('1').checked = true;

                    document.bill_form.Q1Amt.value = document.bill_form.Q1AmtPristine.value;
                    document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                    document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                    document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;

                    qtrAmount = (parseFloat(document.bill_form.Q1AmtPristine.value)) + parseFloat(document.bill_form
                        .Q2AmtPristine.value) + parseFloat(document.bill_form.Q3AmtPristine.value) + parseFloat(
                        document.bill_form.Q4AmtPristine.value);

                    // alert(qtrAmount);

                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                    document.bill_form.amount.value = Math.round((qtrAmount), 2);




                } else {
                    document.getElementById('4').disabled = true;
                    document.getElementById('3').disabled = true;
                    document.getElementById('2').disabled = true;
                    document.getElementById('1').disabled = false;

                    document.getElementById('4').checked = false;
                    document.getElementById('3').checked = false;
                    document.getElementById('2').checked = false;
                    document.getElementById('1').checked = false;

                    document.bill_form.arrearAmt.value = "0.00";
                    document.bill_form.Q1Amt.value = "0.00";
                    document.bill_form.Q2Amt.value = "0.00";
                    document.bill_form.Q3Amt.value = "0.00";
                    document.bill_form.Q4Amt.value = "0.00";

                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = "0.00";
                    document.bill_form.amount.value = "0.00";
                }

            }
            break;

        case 2:
            if (document.getElementById('6') != null) {
                if (document.getElementById('6').checked) // when no arrears
                {
                    document.getElementById('4').disabled = false;
                    document.getElementById('3').disabled = false;
                    document.getElementById('2').disabled = false;



                    document.getElementById('4').checked = true;
                    document.getElementById('3').checked = true;
                    document.getElementById('2').checked = true;



                    document.bill_form.Q2Amt.value = document.bill_form.Q2AmtPristine.value;
                    document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                    document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;

                    qtrAmount = (document.bill_form.Q2AmtPristine.value) + (document.bill_form.Q3AmtPristine.value) + (
                        document.bill_form.Q4AmtPristine.value);


                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                    document.bill_form.amount.value = Math.round((qtrAmount), 2);




                } else {
                    // document.getElementById('5').disabled = false;
                    document.getElementById('4').disabled = true;
                    document.getElementById('3').disabled = true;
                    document.getElementById('2').disabled = false;


                    // document.getElementById('5').checked = false;
                    document.getElementById('4').checked = false;
                    document.getElementById('3').checked = false;
                    document.getElementById('2').checked = false;


                    document.bill_form.Q2Amt.value = "0.00";
                    document.bill_form.Q3Amt.value = "0.00";
                    document.bill_form.Q4Amt.value = "0.00";

                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = "0.00";
                    document.bill_form.amount.value = "0.00";
                }

            }
            break;

        case 3:
            if (document.getElementById('6') != null) {
                if (document.getElementById('6').checked) // when no arrears
                {
                    document.getElementById('4').disabled = false;
                    document.getElementById('3').disabled = false;

                    document.getElementById('4').checked = true;
                    document.getElementById('3').checked = true;

                    document.bill_form.Q3Amt.value = document.bill_form.Q3AmtPristine.value;
                    document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;

                    qtrAmount = (document.bill_form.Q3AmtPristine.value) + (document.bill_form.Q4AmtPristine.value);


                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                    document.bill_form.amount.value = Math.round((qtrAmount), 2);

                } else {

                    document.getElementById('4').disabled = true;
                    document.getElementById('3').disabled = false;

                    document.getElementById('4').checked = false;
                    document.getElementById('3').checked = false;

                    document.bill_form.Q3Amt.value = "0.00";
                    document.bill_form.Q4Amt.value = "0.00";

                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = "0.00";
                    document.bill_form.amount.value = "0.00";
                }

            }
            break;

        case 4:
            if (document.getElementById('6') != null) {
                if (document.getElementById('6').checked) // when no arrears
                {
                    document.getElementById('4').disabled = false;

                    document.getElementById('4').checked = true;

                    document.bill_form.Q4Amt.value = document.bill_form.Q4AmtPristine.value;

                    qtrAmount = (document.bill_form.Q4AmtPristine.value);


                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = Math.round(qtrAmount, 2);
                    document.bill_form.amount.value = Math.round((qtrAmount), 2);

                } else {

                    document.getElementById('4').disabled = false;

                    document.getElementById('4').checked = false;

                    document.bill_form.Q4Amt.value = "0.00";

                    document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
                    document.bill_form.quarterAmount.value = "0.00";
                    document.bill_form.amount.value = "0.00";
                }

            }
            break;


    }
}


function fnDisableQuarters() {
    // checkQrpe();
    // alert('abcd');

    var i, j;
    var n = 4;

    if (document.getElementById(1) == null && document.getElementById(2) != null) {
        document.getElementById(3).disabled = true;
        document.getElementById(4).disabled = true;

        if (document.getElementById('2').checked || document.getElementById('2') == null)

            document.getElementById('3').disabled = false;

        if (document.getElementById('3').checked || document.getElementById('3') == null)

            document.getElementById('4').disabled = false;
    }
    if (document.getElementById(2) == null && document.getElementById(3) != null) {
        document.getElementById(4).disabled = true;
        if (document.getElementById('3').checked || document.getElementById('3') == null)
            document.getElementById('4').disabled = false;
    }
    if (document.getElementById('5') == null) {
        document.getElementById('1').disabled = false; // disable all 4 quarters if arreards are ther
        document.getElementById('2').disabled = true;
        document.getElementById('3').disabled = true;
        document.getElementById('4').disabled = true;
        if (document.getElementById('1').checked || document.getElementById('1') == null)
            document.getElementById('2').disabled = false;
        if (document.getElementById('2').checked || document.getElementById('2') == null)
            document.getElementById('3').disabled = false;
        if (document.getElementById('3').checked || document.getElementById('3') == null)
            document.getElementById('4').disabled = false;
    }
    // arrears are there and quarters in order

    if (document.getElementById('5') != null) {
        document.getElementById('1').disabled = true; // disable all 4 quarters if arreards are ther
        document.getElementById('2').disabled = true;
        document.getElementById('3').disabled = true;
        document.getElementById('4').disabled = true;
    }
    if (document.getElementById('5').checked) {
        document.getElementById('1').disabled = false;
        if (document.getElementById('1').checked)
            document.getElementById('2').disabled = false;
        if (document.getElementById('2').checked)
            document.getElementById('3').disabled = false;
        if (document.getElementById('3').checked)
            document.getElementById('4').disabled = false;
    }
}




function qtr1Clicked() {
    // alert("qtr 1 clicked");
    if (document.getElementById('1') != null) {
        if (document.getElementById('1').checked) {
            arrAmt = Math.round((document.bill_form.arrearAmt.value), 2);


            q1Amt = (document.bill_form.Q1Amt.value);

            qtrAmt = Math.round((q1Amt), 2);


            penaltyAmount = Math.round(Math.round((document.bill_form.setPenalty.value), 0), 2);
            totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
            totAmt1 = Math.round((totAmt), 2);


            document.bill_form.quarterAmount.value = qtrAmt;
            document.bill_form.amount.value = totAmt1;

            if (document.getElementById('2') != null) {
                document.getElementById('2').disabled = false;
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = '0.00';
                document.bill_form.Q3Amt.value = '0.00';
                document.bill_form.Q4Amt.value = '0.00';

            } else {
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = '0.00';
                document.bill_form.Q3Amt.value = '0.00';
                document.bill_form.Q4Amt.value = '0.00';
            }


        } else {
            //  alert("qtr 1 clicked null");

            document.bill_form.arrearAmount.value = "0.00";
            document.bill_form.quarterAmount.value = "0.00";
            document.bill_form.amount.value = "0.00";
            document.bill_form.Q1Amt.value = "0.00";
            document.bill_form.Q2Amt.value = "0.00";
            document.bill_form.Q3Amt.value = "0.00";
            document.bill_form.Q4Amt.value = "0.00";

            document.getElementById('2').checked = false;
            document.getElementById('3').checked = false;
            document.getElementById('4').checked = false;
            document.getElementById('5').checked = false;
            document.getElementById('6').checked = false;

            document.getElementById('1').disabled = true;
            document.getElementById('2').disabled = true;
            document.getElementById('3').disabled = true;
            document.getElementById('4').disabled = true;
            document.bill_form.penaltyAmountRO.value = "0.00";
            document.getElementById('penalty').innerHTML = "0.00";
        }
    }
}

function qtr2Clicked() {
    if (document.getElementById('2') != null) {
        if (document.getElementById('2').checked) {
            arrAmt = Math.round((document.bill_form.arrearAmt.value), 2);
            q1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
            q2Amt = Math.round((document.bill_form.Q2AmtPristine.value), 2);
            console.log(q2Amt);
            penaltyAmount = Math.round(Math.round((document.bill_form.setPenalty.value), 0), 2);
            // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

            qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt);
            qtrAmt = Math.round((qtrAmt), 2);
            totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
            totAmt1 = Math.round((totAmt), 2);
            document.bill_form.quarterAmount.value = qtrAmt;
            document.bill_form.amount.value = totAmt1;

            if (document.getElementById('3') != null) {
                document.getElementById('3').disabled = false;
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = '0.00';
                document.bill_form.Q4Amt.value = '0.00';
            } else {
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = '0.00';
                document.bill_form.Q4Amt.value = '0.00';
            }

        } else {
            penalty = Math.round((document.bill_form.setPenalty.value), 2);
            qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
            arrearAmt = Math.round((document.bill_form.arrearAmount.value), 2);
            document.bill_form.quarterAmount.value = qtr1Amt;
            totAmt = parseFloat(qtr1Amt) + parseFloat(penalty) + parseFloat(arrearAmt);
            totAmt1 = Math.round((totAmt), 2);
            document.bill_form.amount.value = totAmt1;
            document.bill_form.Q2Amt.value = "0.00";
            document.bill_form.Q3Amt.value = "0.00";
            document.bill_form.Q4Amt.value = "0.00";

            document.getElementById('3').checked = false;
            document.getElementById('4').checked = false;
            document.getElementById('6').checked = false;
            document.getElementById('3').disabled = true;
            document.getElementById('4').disabled = true;
        }
    }
}



function qtr3Clicked() {
    if (document.getElementById('3') != null) {
        if (document.getElementById('3').checked) {


            arrAmt = Math.round((document.bill_form.arrearAmt.value), 2);
            q1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
            q2Amt = Math.round((document.bill_form.Q2AmtPristine.value), 2);
            q3Amt = Math.round((document.bill_form.Q3AmtPristine.value), 2);
            penaltyAmount = Math.round((document.bill_form.setPenalty.value), 2);
            // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

            qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt);
            qtrAmt = Math.round((qtrAmt), 2);
            totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
            totAmt1 = Math.round((totAmt), 2);

            document.bill_form.quarterAmount.value = qtrAmt;
            document.bill_form.amount.value = totAmt1;

            if (document.getElementById('4') != null) {
                document.getElementById('4').disabled = false;
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = '0.00';
            } else {
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                document.bill_form.Q2Amt.value = q2Amt;
                document.bill_form.Q3Amt.value = q3Amt;
                document.bill_form.Q4Amt.value = '0.00';

            }

        } else {
            penalty = Math.round((document.bill_form.setPenalty.value), 2);
            qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
            qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value), 2);
            arrearAmt = Math.round((document.bill_form.arrearAmount.value), 2);
            qtrAmt = parseFloat(qtr1Amt) + parseFloat(qtr2Amt);
            totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
            totAmt1 = Math.round((totAmt), 2);
            document.bill_form.quarterAmount.value = math.round(qtrAmt, 2);
            document.bill_form.amount.value = totAmt1;
            document.bill_form.Q3Amt.value = "0.00";
            document.bill_form.Q4Amt.value = "0.00";

            document.getElementById('4').checked = false;
            document.getElementById('6').checked = false;

            document.getElementById('4').disabled = true;
        }
    }
}



function qtr4Clicked() {
    if (document.getElementById('4') != null) {
        if (document.getElementById('4').checked) {


            arrAmt = Math.round((document.bill_form.arrearAmt.value), 2);
            q1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
            q2Amt = Math.round((document.bill_form.Q2AmtPristine.value), 2);
            q3Amt = Math.round((document.bill_form.Q3AmtPristine.value), 2);
            q4Amt = Math.round((document.bill_form.Q4AmtPristine.value), 2);
            penaltyAmount = Math.round((document.bill_form.setPenalty.value), 2);
            // totAmt = parseFloat(arrAmt) + parseFloat(q1Amt);

            qtrAmt = parseFloat(q2Amt) + parseFloat(q1Amt) + parseFloat(q3Amt) + parseFloat(q4Amt);
            qtrAmt = Math.round((qtrAmt), 2);
            totAmt = parseFloat(arrAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
            totAmt1 = Math.round((totAmt), 2);
            document.bill_form.quarterAmount.value = qtrAmt;
            document.bill_form.amount.value = totAmt1;

            document.bill_form.arrearAmt.value = arrAmt;
            document.bill_form.Q1Amt.value = q1Amt;
            document.bill_form.Q2Amt.value = q2Amt;
            document.bill_form.Q3Amt.value = q3Amt;
            document.bill_form.Q4Amt.value = q4Amt;
        } else {
            // qtrAmt = (document.bill_form.Q1AmtPristine.value) + (document.bill_form.Q2AmtPristine.value)+ (document.bill_form.Q3AmtPristine.value);
            penalty = Math.round((document.bill_form.setPenalty.value), 2);
            qtr1Amt = Math.round((document.bill_form.Q1AmtPristine.value), 2);
            qtr2Amt = Math.round((document.bill_form.Q2AmtPristine.value), 2);
            qtr3Amt = Math.round((document.bill_form.Q3AmtPristine.value), 2);
            arrearAmt = Math.round((document.bill_form.arrearAmount.value), 2);
            qtrAmt = Math.round(parseFloat(qtr1Amt) + parseFloat(qtr2Amt) + parseFloat(qtr3Amt), 2);
            totAmt = parseFloat(arrearAmt) + parseFloat(qtrAmt) + parseFloat(penaltyAmount);
            totAmt1 = Math.round((totAmt), 2);
            document.bill_form.quarterAmount.value = qtrAmt;
            document.bill_form.amount.value = totAmt1;
            document.getElementById('6').checked = false;
            document.bill_form.Q4Amt.value = "0.00";
        }
    }
}

function ArrearsClicked() {
    if (document.getElementById(5) != null) {
        if (document.getElementById('5').checked) {
            arrAmt = Math.round((document.bill_form.arrearAmtPristine.value), 2);
            //    arrearPaidDate = document.bill_form.arrearPaidDate.value ;
            totAmt = arrAmt;

            // var preArrAmt = Math.round((document.bill_form.preArrearAmt.value),2);


            var newDate1 = new Date(2016, 05, 12);
            var newDate2 = new Date(2016, 05, 15);
            var currentDate = new Date();



            if (newDate1 <= currentDate && newDate2 >= currentDate) {

                document.getElementById('1').checked = false;
                document.getElementById('1').disabled = true;
                document.getElementById('2').disabled = true;
                document.getElementById('1').value = "N";
                qtrAmt = 0.00;
            } else {
                document.getElementById('1').value = "Y";
                document.getElementById('1').checked = true;

                document.getElementById('1').disabled = true;
                document.getElementById('2').disabled = false;
                q1Amt = eval(document.bill_form.Q1AmtPristine.value);
                document.bill_form.Q1Amt.value = q1Amt;
                qtrAmt = Math.round((q1Amt), 2);
            }


            //var strshortened = arrearPaidDate.slice(0,4);



            var aPenalty = ((1 / 10) * arrAmt);

            //var aPenalty = ((1/10)* preArrAmt) ;

            var roundedNumberPenalty = Math.round(Math.round(aPenalty, 0), 2);

            document.bill_form.setPenalty.value = roundedNumberPenalty;
            var getPenaltyValue = Math.round((document.bill_form.setPenalty.value), 2);
            totalAmount = parseFloat(totAmt) + parseFloat(getPenaltyValue) + parseFloat(qtrAmt);


            totAmt1 = Math.round((totalAmount), 2);


            document.bill_form.penaltyAmountRO.value = roundedNumberPenalty;
            //    alert(roundedNumberPenalty);
            document.getElementById('penalty').innerHTML = roundedNumberPenalty;






            document.bill_form.arrearAmount.value = arrAmt; // assign to botm table
            document.bill_form.quarterAmount.value = qtrAmt;
            document.bill_form.amount.value = totAmt1;
            // document.bill_form.amount.value = totAmt;

            if (document.getElementById('1').value == "Y") {
                document.getElementById('1').disabled = false;
                //        					document.getElementById('1').checked = true;
                document.getElementById('2').disabled = false;
                //
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = q1Amt;
                //document.bill_form.Q1Amt.value = '0.00';
                document.bill_form.Q2Amt.value = '0.00';
                document.bill_form.Q3Amt.value = '0.00';
                document.bill_form.Q4Amt.value = '0.00';

            } else {
                document.bill_form.arrearAmt.value = arrAmt;
                document.bill_form.Q1Amt.value = '0.00';
                document.bill_form.Q2Amt.value = '0.00';
                document.bill_form.Q3Amt.value = '0.00';
                document.bill_form.Q4Amt.value = '0.00';
            }

        } else {
            document.bill_form.arrearAmount.value = "0.00"; // assign to botm table
            document.bill_form.quarterAmount.value = "0.00";
            document.bill_form.amount.value = "0.00";

            document.bill_form.arrearAmt.value = "0.00";
            document.bill_form.Q1Amt.value = "0.00";
            document.bill_form.Q2Amt.value = "0.00";
            document.bill_form.Q3Amt.value = "0.00";
            document.bill_form.Q4Amt.value = "0.00";

            document.getElementById('1').checked = false;
            document.getElementById('2').checked = false;
            document.getElementById('3').checked = false;
            document.getElementById('4').checked = false;
            document.getElementById('5').checked = false;
            document.getElementById('6').checked = false;

            document.getElementById('1').disabled = true;
            document.getElementById('2').disabled = true;
            document.getElementById('3').disabled = true;
            document.getElementById('4').disabled = true;
            //                        document.getElementById('5').disabled = true;
            document.bill_form.penaltyAmountRO.value = "0.00";
            document.getElementById('penalty').innerHTML = "0.00";

        }

    }
}
</script>


<?php include 'includes/footer.php' ?>