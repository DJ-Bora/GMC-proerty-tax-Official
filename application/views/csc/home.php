<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php include 'header.php' ?>
<!--The html below this line is for display purpose only-->

<div class="container">
    <div class="row" style="background-color: white;padding: 20px;">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading text-right">
                    <h4>
                    <div class="btn-group">


                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            CSC LogIn
                        </button>

                            <div class="dropdown-menu dropdown-menu-right">
                            <!-- <button class="dropdown-item" type="button">Action</button>
                            <button class="dropdown-item" type="button">Another action</button>
                            <button class="dropdown-item" type="button">Something else here</button> -->
                            <!-- <?php print_r($_SESSION);?> -->

                            <?php if(isset($_SESSION['csc']['user'] ) && !empty($_SESSION['csc']['user'] )){ ?>
                                <div class="row">
                                    <ul class="navbar-nav ml-auto">
                                        <li class="nav-item">
                                            <img src="<?=STYLE_URL;?>assets/images/csc.png">
                                        </li>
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
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <?php }else{?>
                                <a href="<?=base_url('Csc/csclogin');?>">Login<img src="<?=STYLE_URL;?>assets/images/login.png"></a>
                                <?php }?>
                        </div>
                    </div>
                    </h4>
                    <br>

                        
                    
                </div>

                
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="display-4" style="color: #2a75bb;"><strong>Welcome</strong></h1><br>
                    </div>
                    <div class="col-md-12 text-center">
                        <h3 class="text-center" style="color: #2a75bb; "><strong>Guwahati Municipal Corporation</strong>
                        </h3><br>
                    </div>
                    <div class="col-md-12 text-center">
                        <a href="<?=base_url('Csc/csclogin');?>" class="btn btn-lg btn-outline-primary mx-1">New Holding
                            Number Generate</a> <br><br>
                    </div>
                   
                    <div class="col-md-12 text-center">
                        <a href="https://www.apdcl.org/website/HoldingNoUpdate" class="btn btn-lg btn-outline-primary mx-1">Click here to Link your APDCL Consumer No.</a><br><br>
                    </div>
                    <div class="col-md-12 text-center">
                        <a href="<?=base_url('Csc/nameSearch');?>" class="btn btn-lg btn-outline-primary mx-1">Holding No. Search By Name</a>
                    </div>

                     
               
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php' ?>