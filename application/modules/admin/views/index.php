<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); ?>

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>INET - TET - 2024 | LOGIN</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon
        ============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="<?=$theme_path?>/images/favicon.png">
    <!-- <link rel="shortcut icon" type="image/x-icon" href="http://localhost/tet/themes/bo_theme/images/favicon.ico"> -->
    <!-- Google Fonts
        ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Play:400,700" rel="stylesheet">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/bootstrap.min.css">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/css/font-awesome.min.css">
    <!-- owl.carousel CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/owl.carousel.css">
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/owl.theme.css">
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/owl.transitions.css">
    <!-- animate CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/animate.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/normalize.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/main.css">
     
    <!-- forms CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/form/all-type-forms.css">
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/style.css">
    <!-- responsive CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/responsive.css">

      <link href="<?=$theme_path?>/assets/vendor/simple-datatables/style.css" rel="stylesheet">

<!--     
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css"> -->

     
</head>

<body>
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
    <div class="error-pagewrap">
        <div class="error-page-int">
            <div class="text-center m-b-md custom-login">
                <!-- <h3>TNPSC LOGIN</h3> -->
                <!-- <p>This is the best app ever!</p> -->
            </div>
            <div class="content-error">
                <div class="hpanel">
                    <div class="panel-body">
                        
                             <form method="post" action="<?php echo $this->config->item('base_url'); ?>admin/user_check" onsubmit="return validate();" autocomplete="off">  
                             <div class="text-center m-b-md custom-login">
                            <h3> <div class="sidebar-brand-icon">
                                   <img src="<?=$theme_path?>/images/inet_logo.png" alt="CDAC-2025" width="100" height="70">
                                   <hr/>
                                </div>  LOGIN</h3>
                        </div>
                                <?php 
                                 if($this->session->flashdata('err')){
                               ?>
                                  <div class="alert alert-danger">  
                                   <?php  echo $this->session->flashdata('err'); ?>
                                 </div>
                              <?php    
                              } 
                              ?>
                            <div class="form-group">
                                <label class="control-label" for="username">Username</label>
                                <input type="text" placeholder="Username" name="name" id="name" title="Please enter you username" required="" value="" name="UserInputName" id="UserInputName" class="form-control">
                                
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="password">Password</label>
                                <input type="password" title="Please enter your password" name="passwd" id="passwd" placeholder="******" required="" value="" name="UserInputPassword" id="UserInputPassword" class="form-control">
                                
                            </div>
                             
                             <div class="text-center m-b-md custom-login">
                            <button type="submit" class="btn btn-success btn-block loginbtn">Login</button>
                             
                        </div>
                        <div class="text-center login-footer">
                <span>Powered By I-Net Secure Labs Pvt. Ltd</span>
            </div>
                        </form>
                    </div>
                </div>
            </div>
            
        </div>   
    </div>
    <!-- jquery
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/vendor/jquery-1.12.4.min.js"></script>
    <!-- bootstrap JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/bootstrap.min.js"></script>
    <!-- wow JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/wow.min.js"></script>
   
    <!-- meanmenu JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/jquery.meanmenu.js"></script>
    <!-- owl.carousel JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/owl.carousel.min.js"></script>
    <!-- sticky JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/jquery.sticky.js"></script>
    <!-- scrollUp JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/jquery.scrollUp.min.js"></script>
    <!-- mCustomScrollbar JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="<?=$theme_path?>/assets/js/scrollbar/mCustomScrollbar-active.js"></script>
   
    <!-- tab JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/tab.js"></script>
    <!-- icheck JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/icheck/icheck.min.js"></script>
    <script src="<?=$theme_path?>/assets/js/icheck/icheck-active.js"></script>
    <!-- plugins JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/plugins.js"></script>

  <script src="<?=$theme_path?>/assets/vendor/simple-datatables/simple-datatables.js"></script>

     

    
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
   
</body>

</html>