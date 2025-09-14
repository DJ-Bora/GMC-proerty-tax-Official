<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title></title>
    <style type="text/css">
      
      
    </style>
  </head>
  <body>


  <table border="1" cellpadding="5" cellspacing="0" align="center">
    <tr>
      <td colspan="4" style="text-align: center;">
        <img width="82" height="90" src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.jpg" />
        <h2><i>GUWAHATI MUNICIPAL CORPORATION</i></h2>
      </td>
    </tr>
    <tr>
      <td colspan="4" style="text-align: center;"><b>Payment Receipt / Acknowledgment for Property Tax Bill of the Financial Year: <?php echo wordwrap($fetchDetails[0]->FinancialYear , 4 , '-' , true ) ?></b></td>
    </tr>
    <tr>
        <td colspan="2">Owner Name</td>
         <!-- <td colspan="2"><?=$fetchDetails[0]->OwnerName?></td> -->
        <td colspan="2"><?= ucwords($OwnerName)?></td>
    </tr>
    <tr>
        <td colspan="2">Assessment id (Old)</td>
        <td colspan="2"><?=$fetchDetails[0]->AssessmentKey_Old?></td>
    </tr>
    <tr>
        <td colspan="2">Assessment id (New)</td>
        <td colspan="2"><?=$fetchDetails[0]->AssessmentKey?></td>
    </tr>
    <tr>
        <td colspan="2">Bill No</td>
        <td colspan="2"><?=$fetchDetails[0]->BillNumber?></td>
    </tr>
    <tr>
        <td colspan="2">Arrear Amount Due</td>
        <td colspan="2"><?=$fetchDetails[0]->ArrearAmount?></td>
    </tr>
    <tr>
        <td colspan="2">Current Year Amount Due</td>
        <td colspan="2"><?= number_format((float)$fetchDetails[0]->TotalBillAmount - $fetchDetails[0]->AmountPaid, 2, '.', ''); ?></td>
    </tr>
    <tr>
        <td colspan="2">Total Bill Amount Due</td>
        <td colspan="2"><?= number_format((float)$fetchDetails[0]->TotalBillAmount - $fetchDetails[0]->AmountPaid + $fetchDetails[0]->ArrearAmount, 2, '.', ''); ?></td>
    </tr>
    <tr>
        <td colspan="2">Amount Paid</td>
        <td colspan="2"><?=$fetchDetails[0]->AmountPaid?></td>
    </tr>
    <tr>
        <td colspan="2">Paid upto</td>
        <td colspan="2">Q<?=$fetchDetails[0]->Quarter?></td>
    </tr>



 
</table>
<p style="text-align: center;">Note : Generation of holding number is not a proof of property ownership</p>
  </body>
</html>