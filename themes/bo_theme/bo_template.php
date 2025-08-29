<?php $cur_view = $this->router->method; ?>

<?php $theme_path = $this->config->item('theme_locations') . $this->config->item('active_template'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php $theme_path = $this->config->item('theme_locations') . $this->config->item('active_template'); ?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>INET - TET - 2024</title>



    <!-- Custom styles for this template-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!-- favicon
        ============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="<?= $theme_path ?>/images/favicon.png">
    <!-- Google Fonts
        ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/bootstrap.min.css">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/font-awesome.min.css">
    <!-- owl.carousel CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/owl.carousel.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/owl.theme.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/owl.transitions.css">
    <!-- animate CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/animate.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/normalize.css">
    <!-- meanmenu icon CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/meanmenu.min.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/main.css">
    <!-- forms CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/form/all-type-forms.css">
    <!-- educate icon CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/educate-custon-icon.css">

    <!-- mCustomScrollbar CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/scrollbar/jquery.mCustomScrollbar.min.css">
    <!-- metisMenu CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/metisMenu/metisMenu.min.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/metisMenu/metisMenu-vertical.css">
    <!-- calendar CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/calendar/fullcalendar.min.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/calendar/fullcalendar.print.min.css">
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/alerts.css">
    <!-- style CSS
        ============================================ -->
    <!-- modals CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/modals.css">
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/style.css">
    <!-- notifications CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/notifications/Lobibox.min.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/notifications/notifications.css">

    <!-- responsive CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/responsive.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/data-table/bootstrap-table.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/data-table/bootstrap-editable.css">
    <!-- modernizr JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/vendor/modernizr-2.8.3.min.js"></script>

    <!-- <link href="<?= $theme_path ?>/assets/vendor/simple-datatables/style.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link href="<?= $theme_path ?>/assets/vendor/simple-datatables/style.css" rel="stylesheet">


    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            /* pushes footer down */
        }




        .footer-copyright-area {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            background-color: #007bff;
            color: #fff;
            text-align: center;
            padding: 10px 0;
            z-index: 999;
        }

        /* Add this to your <style> section or main CSS file */
        .metismenu .active>a {
            background-color: lightgray !important;
            color: black !important;
            border-radius: 2px;
        }
    </style>


</head>


<script type="text/javascript">
    var BASE_URL = '<?php echo $this->config->item('base_url'); ?>';
    var Them_path = '<?= $theme_path; ?>';
</script>

<!-- Datepicker -->


<!-- Template Main CSS File -->
<link href="<?= $theme_path ?>/assets/css/style.css" rel="stylesheet">


<body>


    <?php
    $ftch_class = $this->router->fetch_class(); //this is for
    $ftch_method = $this->router->fetch_method();

    if ($ftch_method == 'dashboard') {
        $dashboard_active = 'active'; // or ''
        $rep = 'collapsed';
    } elseif ($ftch_method == 'reports') {
        $dashboard_active = 'collapsed';
        $rep = 'active';
    } else {
        $dashboard_active = '';
        $rep = '';
    }

    ?>
    <!-- Start Left menu area -->
    <div class="left-sidebar-pro">
        <nav id="sidebar" class="">
            <div class="sidebar-header">
                <a href="<?php echo $this->config->item('base_url'); ?>admin/index"><img class="main-logo"
                        src="<?= $theme_path ?>/images/inet_logo.png" alt="" style="margin-bottom: 3px; margin-top: 2px;" /></a>
                <strong><a href="<?php echo $this->config->item('base_url'); ?>admin/index"><img
                            src="<?= $theme_path ?>/images/inet_logo.png" alt="" /></a></strong>
            </div>
            <hr />
            <div class="left-custom-menu-adp-wrap comment-scrollbar">
                <nav class="sidebar-nav left-sidebar-menu-pro text-dark">

                    <ul class="metismenu" id="menu1">
                        <li class="nav-item <?= $dashboard_active ?>">
                            <a class="nav-link" style="color: black; font-size: 20px;"
                                href="<?php echo $this->config->item('base_url'); ?>admin/dashboard">
                                <i class="bi bi-grid"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item <?= $rep ?>">
                            <a class="nav-link" style="color: black; font-size: 20px;"
                                href="<?php echo $this->config->item('base_url'); ?>admin/reports">
                                <i class="bi bi-file-ruled-fill"></i>
                                <span>Reports</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </nav>
    </div>
    <!-- End Left menu area -->
    <!-- Start Welcome area -->
    <div class="all-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="logo-pro">
                        <a href="<?php echo $this->config->item('base_url'); ?>admin/dashboard"><img class="main-logo"
                                src="<?= $theme_path ?>/images/inet_logo.png" alt="" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-advance-area">
            <div class="header-top-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="header-top-wraper">
                                <div class="row">
                                    <div class="col-lg-1 col-md-0 col-sm-1 col-xs-12">
                                        <div class="menu-switcher-pro">
                                            <button type="button" id="sidebarCollapse"
                                                class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
                                                <i class="educate-icon educate-nav"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-7 col-sm-6 col-xs-12">

                                    </div>
                                    <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                                        <div class="header-right-info">
                                            <ul class="nav navbar-nav mai-top-nav header-right-menu">


                                                <li class="nav-item">
                                                    <a href="#" data-toggle="dropdown" role="button"
                                                        aria-expanded="false" class="nav-link dropdown-toggle">
                                                        Welcome
                                                        <span class="admin-name"><?php echo $user_det['name']; ?>
                                                        </span>
                                                        <i class="fa fa-angle-down edu-icon edu-down-arrow"></i> <img
                                                            src="<?= $theme_path ?>/assets/img/product/pro4.jpdg"
                                                            alt="" />
                                                    </a>
                                                    <ul role="menu"
                                                        class="dropdown-header-top author-log dropdown-menu animated zoomIn">
                                                    
                                                        <li><a
                                                                href="<?php echo $this->config->item('base_url'); ?>admin/logout"><span
                                                                    class="edu-icon edu-locked author-log-ic"></span>Log
                                                                Out</a>
                                                        </li>
                                                    </ul>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">



                                        <li class="nav-item">
                                            <a class="nav-link <?= $dashboard_active ?>"
                                                style="color: black; font-size: 20px;"
                                                href="<?php echo $this->config->item('base_url'); ?>admin/dashboard">
                                                <i class="bi bi-grid"></i>
                                                <span>Dashboard</span>
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link <?= $rep ?>" style="color: black; font-size: 20px;"
                                                href="<?php echo $this->config->item('base_url'); ?>admin/reports">
                                                <i class="bi bi-file-ruled-fill"></i>
                                                <span>Reports</span>
                                            </a>
                                        </li>

                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->



        </div>

        <div>

            <?php echo $content; ?>

        </div>
        <div class="footer-copyright-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="footer-copy-right">
                            <p>Powered By <a href="https://www.i-net.in/" target="_blank">I-Net Secure Labs Pvt Ltd</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jquery
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/vendor/jquery-1.12.4.min.js"></script>
    <!-- bootstrap JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- wow JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/wow.min.js"></script>
    <!-- price-slider JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/jquery-price-slider.js"></script>
    <!-- meanmenu JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/jquery.meanmenu.js"></script>
    <!-- owl.carousel JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/owl.carousel.min.js"></script>
    <!-- sticky JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/jquery.sticky.js"></script>
    <!-- scrollUp JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/jquery.scrollUp.min.js"></script>
    <!-- counterup JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/counterup/jquery.counterup.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/counterup/waypoints.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/counterup/counterup-active.js"></script>
    <!-- mCustomScrollbar JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/scrollbar/mCustomScrollbar-active.js"></script>
    <!-- metisMenu JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/metisMenu/metisMenu.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/metisMenu/metisMenu-active.js"></script>

    <!-- data table JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/data-table/bootstrap-table.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/tableExport.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/data-table-active.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/bootstrap-table-editable.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/bootstrap-editable.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/bootstrap-table-resizable.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/colResizable-1.5.source.js"></script>
    <script src="<?= $theme_path ?>/assets/js/data-table/bootstrap-table-export.js"></script>
    <script src="<?= $theme_path ?>/assets/js/datatable_export/datatables.min.js"></script>

    <!-- calendar JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/calendar/moment.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/calendar/fullcalendar.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/calendar/fullcalendar-active.js"></script>
    <!-- plugins JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/plugins.js"></script>

    <!-- datepicker JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/datepicker/jquery-ui.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/datepicker/datepicker-active.js"></script>
    
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
   <script src="<?= $theme_path ?>/assets/vendor/simple-datatables/simple-datatables.js"></script>

    

    <!-- main JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/main.js"></script>




</body>

</html>