<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>UserOnlinePayment<?php echo $STYLE_URL ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo STYLE_URL;?>assets/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?php echo STYLE_URL;?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo STYLE_URL;?>assets//css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <style>
    @media only screen and (max-width: 500px) {
        /* .hero-image { background-image: url(../images/image.jpg); } */
        .login{
          text-align: center;
        }
        .login2{
          text-align: center;
          padding: 0px ;
        }
    }
    @media only screen and (min-width: 500px) {
      .login{
          text-align: right;
          padding: 30px;
        }
        .login2{
          text-align: left;
          padding: 50px 30px 30px 0;
          margin-left:50px;
        }
    }
  </style>
</head>
<body class="hold-transition <?php echo !isset($body_classes)?'login-page':$body_classes ?>" style="height: auto; background-color: #2a75bb;">


<div class="row col-md-12" style="background-color: #ffff; padding-bottom: 0px; margin-bottom: 10px; ">
    <div class="col-md-3 login">
		<img src="<?php echo STYLE_URL; ?>assets/img/Gmc_logo.jpg" style="width: 6rem;"/>
  </div>

    <div class="col-md-7 login2">
	    <h1 class="" style="color: #2a75bb; "><strong>Guwahati Municipal Corporation</strong></h1>
    </div>
</div>
