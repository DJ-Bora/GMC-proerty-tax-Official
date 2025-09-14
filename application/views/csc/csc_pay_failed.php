
<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<div class="container">
        <div class="row text-center" style="background-color: white;padding: 1px; padding-bottom: 18px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">                            
                <div class="panel-heading" style="padding: 8px; border-radius: 4px; "><h4>Payment Receipt / Acknowledgment for Property Tax Bill</h4></div>
                <div class="row" style="float: right;">
                <?php
                  // echo $csc;
                  if(isset($_SESSION['csc']['user']))
                  {
                    ?>
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >
                            CSC
                        </button>
                    <div class="dropdown-menu dropdown-menu-right">
                            <?php if(isset($_SESSION['csc']['user'] ) && !empty($_SESSION['csc']['user'] )){ ?>
                                <div class="row">
                                    <ul class="navbar-nav ml-auto">
                                        <li class="nav-item">
                                            <!-- <img src="<?=STYLE_URL;?>assets/images/csc.png"> -->
                                        <!-- </li> -->
                                        <li class="nav-item">
                                            <ul class="navbar-nav ml-auto mt-3 mt-lg-0">
                                                <li class="nav-item px-lg-2 dropdown d-menu">
                                                    <a class="nav-link dropdown-toggle" href="#" id="dropdown01"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="d-inline-block d-lg-none icon-width">
                                                            <i class="far fa-caret-square-down"></i></span>Hi , <b><?=$_SESSION['csc']['user']->username;?></b>
                                                            <polyline points="6 9 12 15 18 9"></polyline></svg>
                                                    </a>
                                                    <div class="dropdown-menu shadow-sm sm-menu" aria-labelledby="dropdown01">
                                                        <a class="dropdown-item"
                                                            href="<?=base_url('Csc/csclogout');?>">Logout</a>
                                                    </div>
                                                </li>
                                                <li class="nav-item px-lg-2 dropdown d-menu">
                                                    <a href="<?=base_url('Csc');?>">New Holding No Generate</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <?php }else{?>
                                <a href="<?=base_url('Csc/csclogin');?>">Login asdasda<img src="<?=STYLE_URL;?>assets/images/login.png"></a>
                                <?php }?>
                        </div>
                                <!-- <a class="dropdown-item" href="<?=base_url('Csc/csclogout');?>">Logout</a> -->
                        <?php
                            }
                        ?>
                </div>
					<!-- <form name="payBillsDefault" method="post" action="<?php echo base_url('Csc/refund'); ?>"> -->
                        <input type="hidden" name="Status" class="" value="<?=$Status?>">
<!-- 
                        <input type="hidden" name="merchant_id" class="" value="<?=$merchant_id?>">
                        <input type="hidden" name="merchant_txn" class="" value="<?=$merchant_txn?>">
                        <input type="hidden" name="merchant_txn_datetime" class="" value="<?=$merchant_txn_datetime?>"> -->
                            <div class="row">
                                <p>
                                    <?=$msg?>
                                </p>
                            <table class="table table-striped table-bordered table-hover" >
                                <!-- <tr>
                                    <td class="col-md-6">Reference No.</td>
                                    <td class="col-md-6"><?=$PRN?></td>
                                </tr> -->

                                 
                                <tr>
                                    <td>Status :</td>
                                    <td><?=$Status?></td>
                                </tr>

                                  </table>
                            </div>
                            <!-- <div class="row">
                                <div class="col-md-12 text-center">
                                    <input type="submit" value="Refund" class="btn btn-success">
                                </div>
                            </div> -->
                            
                    </form>
                </div>
            </div>
        </div>
        </div>

                              
<?php include 'footer.php' ?>
