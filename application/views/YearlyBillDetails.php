<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>


<div class="container">
    <div class="row">
      <div class="col-md-12">
        <p class="text-center" style="padding-top: 8px;">
          <img src="<?php echo STYLE_URL;?>assets/img/Gmc_logo.png" />
        <h3 class="text-center" style="color: #fff;">Guwahati Municipal
          Corporation</h3></p>
      </div>
    </div>
    <div class="row" style="padding: 12px; background-color: #fff;">

      <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <?php foreach ($yearDetails as $row): ?>
         <tr>
              <td colspan="8" class="Head" align="center"><?php echo $row->FinancialYear ?></td>
          </tr>
          <tr>
             <td class="Head" >BillNo</td>
                    <td class="Head" >Pay By Date</td>
                    <td class="Head">Previous Arrear Amount</td>
                    <td class="Head" >Total Bill Amount </td>
                    <td class="Head" >Status</td>
                    <td class="Head">View/ Print Bill</td>
                    <td class="Head">Receipt</td>
                    <td class="Head"> Money Receipt</td>
          </tr>

          <tr>
              <td><?php echo $row->BillNumber ?></td>
              <td><?php echo $row->Q4PayByDate ?></td>
              <td><?php echo $row->ArrearAmount ?></td>
              <td><?php echo $row->TotalBillAmount ?></td>
              <td><?php echo $row->PaymentStatus ?></td>
              <td>View</td>
              <td></td>
              <td></td>
              
          </tr>

        <?php endforeach ?>

        </table>
         
    </div>
</div>


<footer class="footer-txt text-center">
    <p>
      <a href="javascript:popuphtml('/GMCPortal/PrivacyPolicy.jsp');">Privacy
        Policy</a> | <a
        href="javascript:popuphtml('/GMCPortal/RefundPolicy.jsp');">Refund/Cancellation
        Policy</a> | <a href="javascript:popuphtml('/GMCPortal/List.jsp');">List
        of Products and Services</a>
    </p>
    <p style="font-size: 11px;">
      Design and Developed By <a href="#">TapApp Infotech</a>
    </p>
  </footer>

<?php include 'footer.php' ?>


