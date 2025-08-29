<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="">
        <meta http-equiv="Cache-control" content="public"/>
        <meta http-equiv="expires" content="Tue, 29 Sep 2015 1:00:00 GMT" />
        <?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); ?>
		<link href="<?=$theme_path?>/images/favicon.png" rel="shortcut icon">
        <title> Election 2019 | Election Surveillance </title>		
        <link type="text/css" href="<?= $theme_path; ?>/css/style.default_login.css" rel="stylesheet">
		<?php /*?><link href="<?=$theme_path?>/css/morris.css" rel="stylesheet">
        <link href="<?=$theme_path?>/css/select2.css" rel="stylesheet" />
        <link href="<?=$theme_path?>/css/jquery-ui.css" rel="stylesheet" /><?php */?>
        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
        <script src="js/html5shiv.js"></script>
        <script src="js/respond.min.js"></script>
        <![endif]-->
        <style>
@-webkit-keyframes blinker
{
  from {opacity: 1.0;}
  to {opacity: 0.0;}
 
}
.blink{
	text-decoration: blink;
	-webkit-animation-name: blinker;
	-webkit-animation-duration: 2.5s;
	-webkit-animation-iteration-count:infinite;
	-webkit-animation-timing-function:ease-in-out;
	-webkit-animation-direction: alternate;
}


@keyframes blink {  
    0% { color:green; }
    100% { color:yellow; }
}
@-webkit-keyframes blink {
    0% { color:green; }
    100% { color:yellow; }
}
.fls_txt {
    -webkit-animation: blink 2s linear infinite;
    -moz-animation: blink 2s linear infinite;
    -ms-animation: blink 2s linear infinite;
    -o-animation: blink 2s linear infinite;
    animation: blink 2s linear infinite;
} 
</style>
    </head>

    <body class="signin" style="background:" onLoad="randomString()"><!--onLoad="randomString()"-->
        
        
        <section>
            <div class="contentpanel">
            <!--<center><div class="fls_txt" style="margin-top:50px; color:#FF0; font-size:32px;">எமது இனிய பொங்கல் நல்வாழ்த்துக்கள் !</div></center>-->
            <?php echo $content;?>
            </div>
        </section>


        <script type="text/javascript" src="<?= $theme_path; ?>/js/jquery-1.11.1.min.js"></script>        
      <?php /*?>  <script src="<?= $theme_path; ?>/js/jquery-migrate-1.2.1.min.js"></script>
        <script src="<?= $theme_path; ?>/js/bootstrap.min.js"></script>
        <script src="<?= $theme_path; ?>/js/modernizr.min.js"></script>
        <script src="<?= $theme_path; ?>/js/pace.min.js"></script>
        <script src="<?= $theme_path; ?>/js/retina.min.js"></script>
        <script src="<?= $theme_path; ?>/js/jquery.cookies.js"></script>
        <script src="<?= $theme_path; ?>/js/custom.js"></script><?php */?>
        
        <!-- Datepicker -->
       <?php /*?> <script src="<?= $theme_path; ?>/js/jquery-ui.js"></script>
		<script>
			$(function() {
			$( ".date" ).datepicker();
			});
        </script><?php */?>

    </body>
</html>
