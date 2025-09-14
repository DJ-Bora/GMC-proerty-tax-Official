<html>
<body>
<?php include 'BridgePGUtil.php';
    $bconn = new BridgePGUtil();
    date_default_timezone_set('Asia/Kolkata');
    $p = array(
        // 'csc_id' => '500100100013 ',
        'csc_id' => $csc_id,
        'merchant_id' => '92308',//'93838',
        'merchant_receipt_no' => 'Recpt#' . rand(100,999),
        'return_url' => 'http://localhost:80/ptax/Csc/csc_pay_success',
        'cancel_url' => 'http://localhost:80/ptax/Csc/csc_pay_cancel',
        // 'txn_amount' => '35.40',
        'txn_amount' => $totalamount,
        'product_id' =>'9230825562',
        'merchant_txn_date_time'=>date('Y-m-d H:i:s'),
        'merchant_txn' => 'MW' . rand(1000, 9999),


        'product_name'           => 'my product',
        'amount_parameter'       => 'NA',
        'txn_mode'               => 'D',
        'txn_type'               => 'D',
        'csc_share_amount'       => '0',
        'pay_to_email'           => 'NA',
        'Currency'               => 'INR',
        'Discount'               => '0',
        'param_1'                => $assessment_id,
        'param_2'                => 'NA',
        'param_3'                => 'NA',
        'param_4'                => 'NA'
    );
    
    $bconn->set_params($p);
    $enc_text = $bconn->get_parameter_string(); 
    $frac = $bconn->get_fraction();		
   // print_r($enc_text);exit;	
?>


<form method="post" name="redirect" action="https://payuat.csccloud.in/v1/payment/<?php echo $frac;?>">

    <input type="hidden" name="message" value="<?=$enc_text;?>" />

</form>
<script language='javascript'>document.redirect.submit();</script>
</body>
</html>