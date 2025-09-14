
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Payment Receipt / Acknowledgment for Property Tax Bill</h4></div>

					<form name="payBillsDefault" method="post" action="<?php echo base_url('Csc/transaction_reversal'); ?>">
                        <input type="hidden" name="merchant_id" class="" value="<?=$merchant_id?>">
                        <input type="hidden" name="merchant_txn" class="" value="<?=$merchant_txn?>">
                        <input type="hidden" name="merchant_txn_datetime" class="" value="<?=$merchant_txn_datetime?>">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <h3 class="text-danger">
                                        <b><?=$msg?></b>
                                    </h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <input type="submit" id="reversal_button" value="Return Reversal" disabled="true" class="btn btn-success">
                                    <p class="text-danger">Note:- Please wait Reversal will be initiated only after 120 seconds of the transaction.</p>
                                </div>
                            </div>
                            
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
<script>
    $(document).ready(function() {
    setTimeout(function() {
        //  $('#reversal_button')
         $('#reversal_button').removeAttr('disabled');
    }, 120000);
});
</script>
