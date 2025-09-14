<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF</title>
    <style>
        .w-100
        {
            width:100%;

            font-size: 9px;
           
        }
        .w-33
        {
            width:33%;
        }
        .w-33 p , .w-33 h2 , .w-33 h3 , .w-33 h4 , .w-33 h5
        {
            padding:0px;
            margin:0px;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        .align-right
        {
            text-align:right;
        }
        .align-left
        {
            text-align:left;
        }
        .center
        {
            text-align:center;
        }
        .padding-20
        {
            padding:0px 20px;
        }
        .bg-black
        {
            background-color:black;
            color:white;
        }
        .bg-gray
        {
            background-color:#b6b3b3;
            color:black;
        }
        .dot-border
        {
            border-bottom:1px dotted black;
            margin:10px 0px;
        }
        .b-border
        {
            border-bottom:1px solid black;
        }




      .qrcode{
            width: 70px;
            height: 70px;

        }

        .cl_print {
            page-break-before: always;
            margin-top: 5px;
           /* width: 840px;*/
        }

        .cl_print:first-child {
            page-break-before: avoid;
            margin-top: 5px;
           /* width: 840px;*/
        }
        
    </style>
</head>
<body>
<?php

    //var_dump($rcpt_data);exit;
    if(!empty($rcpt_data))
        {
        $x = 1;
        $z = 1;
        $p=1;
        // Total items in the rcpt_data
        $total_items = count($rcpt_data);
        
        foreach($rcpt_data as $r_data):
            // Check if $x is bigger than 3 then we set it back to 1
            $x = ($x > 1) ? 1 : $x;
            $p = ($p > 1) ? 1 : $p;
            // if $x = 1 then we start a new row
            
           /* if($x == 1){

                // if $p = 1 then we start a new page                
                echo ($p == 1) ? '<div class="cl_print">' : '<div>';

            }*/



                ?>

<div class="cl_print">
    
    <h1 style="text-align:left;margin-bottom: -100px;"><img src="<?= base_url('assets/img/Gmc_logo.jpg');?>" width="80"/></h1>
    <h1 style="text-align:right;margin: 0px;padding: 0px;">Guwahati Municipal Corporation</h1>
    <h6 style="text-align:right;margin: 0px;padding: 0px;">(Under Sec.186 to 188 of the Guwahati Municipal Corporation Act. 1971)</h6>
    <h2 style="text-align:right;margin: 0px;padding: 0px;">BILL CUM NOTICE OF DEMAND</h2>
    <div style="padding-top:5px;">
        <table class="w-100">
            <tr>
                <td class="w-33" rowspan="2">
                    <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                    <p>Name and Address of Owner:</p>
                    <h2><?= $r_data['OwnerName']?></h2>
                    <p>Area:<?= $r_data['LocationName']?></p>
                </td>
                <td class="w-33">
                    
                    <p>Annual Rateable Value::<strong><?= $r_data['AnnualRateableValue']?></strong></p>
                    <p>Usage Type:<strong><?= $r_data['BuildingUsage']?></strong></p>
                    <p>House No: <strong><?= $r_data['HouseNo']?></strong> </p>
                    <p>Road Number:<strong><?= $r_data['RoadNo']?></strong></p>
                </td>
                <td class="w-33 align-right">
                    <p>Bill No: <?= $r_data['BillNumber']?></p>
                    <p>Bill Date: <?= $r_data['BillDate']?></p>
                    <p>Bill Year: <?= $r_data['FinancialYear']?></p>
                </td>
            </tr>
            <tr>
                
                <td class="w-33">
                    <p>Zone (New):<strong><?= $r_data['Zone']?></strong></p>
                    <p>Ward (New):<strong><?= $r_data['Ward']?></strong></p>
                    <p>Holding No (New):<strong><?= $r_data['HoldingNo']?></strong></p>
                    <p>Assessment Id (New):<strong><?= $r_data['AssessmentKey']?></strong></p>
                </td>
                <td class="w-33 align-right">
                    <p>Zone (Old):<strong><?= $r_data['Zone_Old']?></strong></p>
                    <p>Ward (Old):<strong><?= $r_data['Ward_Old']?></strong></p>
                    <p>Holding No (Old):<strong><?= $r_data['HoldingNo_Old']?></strong></p>
                    <p>Assessment Id (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                </td>
            </tr>
        </table>

        <table class="w-100">
            <tr class="bg-black">
                <th class="" rowspan="2">
                    S.No
                </th>
                <th class="">
                    Details
                </th>
                <th class="">
                    Month 1 Amount (RS)
                </th>
                <th class="">
                    Month 2 Amount (RS)
                </th>
                <th class="">
                    Month 3 Amount (RS)
                </th>
                <th class="">
                    Month 4 Amount (RS)
                </th>
                <th class="">
                    Month 5 Amount (RS)
                </th>
                <th class="">
                    Month 6 Amount (RS)
                </th>
                <th class="">
                    Month 7 Amount (RS)
                </th>
                <th class="">
                    Month 8 Amount (RS)
                </th>
                <th class="">
                    Month 9 Amount (RS)
                </th>
                <th class="">
                    Month 10 Amount (RS)
                </th>
                <th class="">
                    Month 11 Amount (RS)
                </th>
                <th class="">
                    Month 12 Amount (RS)
                </th>
                <th class="" rowspan="2">
                    Total Amount (Rs)
                </th>
            </tr>
            <tr class="bg-black">
                
                <th class="bg-gray">
                    <span>Pay By Date</span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q1PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q2PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q3PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q4PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q5PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q6PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q7PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q8PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q9PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q10PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q11PayByDate']?></span>
                </th>
                <th class="bg-gray">
                    <span><?= $r_data['Q12PayByDate']?></span>
                </th>
            </tr>
            <tr class="">
                <td class="">
                    1
                </td>
                <td class="">
                   General Tax
                </td>
                <td class="">
                   <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>

                <td class="">
                   <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>

                <td class="">
                   <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>
                <td class="">
                    <?= $r_data['GeneralTax']?>
                </td>

                <td class="">
                    <?= 12*$r_data['GeneralTax']?>
                </td>
            </tr>
            <tr class="">
                <td class="">
                    2
                </td>
                <td class="">
                   Light Tax
                </td>
                <td class="">
                    
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>

                <td class="">
                    
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>

                <td class="">
                    
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>
                <td class="">
                    <?= $r_data['LightTax']?>
                </td>

                <td class="">
                    <?= 12*$r_data['LightTax']?>
                </td>
            </tr>
            <tr class="">
                <td class="">
                    3
                </td>
                <td class="">
                   Water Tax
                </td>
                <td class="">
                    <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                    <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                   <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                   <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                    <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                    <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                   <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                   <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                    <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                    <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                   <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                   <?= $r_data['WaterTax']?>
                </td>
                <td class="">
                    <?= 12*$r_data['WaterTax']?>
                </td>
            </tr>
            <tr class="">
                <td class="">
                    4
                </td>
                <td class="">
                   Scavening Tax
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>

                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>

                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= $r_data['ScavengingTax']?>
                </td>
                <td class="">
                    <?= 12*$r_data['ScavengingTax']?>
                </td>
            </tr>
           
            <tr class="">
                <td class="">
                    5
                </td>
                <td class="">
                   Urban Tax
                </td>
                <td class="">
                    <?= $r_data['UrbanTax']?>
                </td>
                <td class="">
                   <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                    <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                   <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                    <?= $r_data['UrbanTax']?>
                </td>
                <td class="">
                   <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                    <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                   <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                    <?= $r_data['UrbanTax']?>
                </td>
                <td class="">
                   <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                    <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                   <?= $r_data['UrbanTax1']?>
                </td>
                <td class="">
                    <?= $r_data['UrbanTax']?>
                </td>
            </tr>
            <tr class="">
                <td class="" colspan="2">
                    Current amount payable for (if paid with in Pay-by-Date)
                </td>
                <td class="">
                <b><?= $r_data['Q1BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q2BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q3BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q4BillAmount']?></b>
                </td>


                <td class="">
                <b><?= $r_data['Q5BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q6BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q7BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q8BillAmount']?></b>
                </td>


                <td class="">
                <b><?= $r_data['Q9BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q10BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q11BillAmount']?></b>
                </td>
                <td class="">
                <b><?= $r_data['Q12BillAmount']?></b>
                </td>

                <td class="">
                    <b><?= $r_data['Q1BillAmount']+$r_data['Q2BillAmount']*11?></b>
                </td>
            </tr>
            <tr class="">
                <td class="center" colspan="8">
                    Arrear Amount as  is <b><?= $r_data['ArrearAmount'] ?></b>
                </td>
                <td class="center" colspan="7">    
                    Penalty (@10%) On Arrear Amount is <b><?= $r_data['TotalPenaltyAmount'] ?></b>
                </td>
            </tr>
            <tr class="">
                <td class="center" colspan="15">
                   <h4>Total Amount due for <?= $r_data['FinancialYear']?> Rs. <b>
                    <?= $r_data['TotalBillAmount']+$r_data['ArrearAmount']+$r_data['TotalPenaltyAmount']?></b></h4>
                </td>
            </tr>
            <tr class="">
                <td class="" colspan="15">
                   <small>**P1 pay your bills within the Pay-By-Date as specified. Terms & Conditions overleaf. This is a computer generated bill and does not require any signature.  </small>
                </td>
            </tr>
        </table>

        </div>


        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 12</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q12PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>




        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 11</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q11PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>


        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 10</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q10PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>

        

        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 9</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q9PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>




        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 8</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q8PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>


        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 7</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q7PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>


        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 6</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q6PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>



        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 5</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q5PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>


        
        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 4</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q4PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>

         <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 3</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['FinancialYear']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q3PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>

        <div class="dot-border"></div>
        <table class="w-100">
               <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 2</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['OldBillNo']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q2PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>

        <div class="dot-border"></div>
        <table class="w-100">
                <tr>
                    <td class="w-33 padding-20">
                        <img src="<?= base_url($r_data['qr']);?>" class="qrcode">
                        <p>Name:</p>
                        <h2><?=$r_data['OwnerName']?></h2>
                        <p>Area:</p>
                    </td>
                    <td class="w-33 padding-20">
                        <h3 class="b-border center">Month 1</h3>
                        <p>Assessment ID (New): <strong><?= $r_data['AssessmentKey']?></strong> </p>
                        <p>Assessment ID (Old):<strong><?= $r_data['AssessmentKey_Old']?></strong></p>
                        <p>Bill No : <strong><?= $r_data['OldBillNo']?></strong></p>
                        <p>Bill Date : </p>
                        <p>Bill Year : <strong><?= $r_data['BillNumber']?></strong></p>
                        <p>Pay-by-Date : <strong><?= $r_data['Q1PayByDate']?></strong></p>
                    </td>
                    <td class="w-33 padding-20">
                        <h4 class="b-border center">Arrear due on</h4>
                        <h5 class="b-border center">Amount Paid Rs:</h5>
                        <p>Cheque/</p>
                        <p>DD/</p>
                        <p>Pay Order</p>
                    </td>
                </tr>
                <tr>
                    <th class="align-left" colspan="2">
                        Bank Name: 
                    </th>
                    <th class="align-left">
                        Branch Name: 
                    </th>
                </tr>
        </table>
        
       
   </div> 

   </div>    
        
    <?php
            // Check if $x is equal to 2 or if $z equal to the total of the items in the clRecords
            // then its true we close the row
           
            $x++;
            $z++; 
            $p++;
        endforeach;
    }?>   
</body>
</html>
