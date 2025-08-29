<?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); 
$t = time(); $cur_time = date("Y-m-d",$t);?>
 
<link href="<?=$theme_path?>/css/style.css" rel="stylesheet">

  <div class="breadcome-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="breadcome-list single-page-breadcome">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="breadcome-heading">
                                             
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <ul class="breadcome-menu">
                                            <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                            </li>
                                            <li><span class="bread-blod">Print ID Cards</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1>ID Card <span class="table-project-n">User</span> Details</h1>
                                     
                                                <div class="form-group row">
                                                     <div class="col-lg-12 text-right">
                                                             <input class="btn btn-success" type="button" id="btnPrint" value="Print ID Cards" >
                                                     </div>
                                                     <!-- <div class="col-sm-4">
                                                        
                                                     </div> -->
                                                 </div>
                                            
                                        
                                </div>
                            </div>
                            <div class="sparkline13-graph printdiv" id="printcontent">
                                <div class="row">
                                                        <?php
                                                       if(isset($r_history) && !empty($r_history))
                                                        {
                                                            $i =1;
                                                                foreach($r_history as $val)
                                                                { 

                                                                    //$count = sizeof($r_history);
                                                                   // $cols = 4;
                                                                 
                                                                    ?>

                                                                   
                                                                      <div class="col-sm-6"> 
                                                                        <div class="id-card-holder order_summery" id="contenttoprint">
                                                                            <div class="id-card">
                                                                                <div class="header">
                                                                                    <img src="<?php echo $this->config->item('base_url')?>images/inet_logo.png" width="70" height="50">
                                                                                </div>
                                                                                <h2>COMPUTER - BASED EXAMINATION CCTV SURVEILLANCE - 2025<br/><?=$val['state_name']?>, <?=$val['c_name']?></h2>
                                                                                <div class="photo" style="margin:5px;">
                                                                                    <?php if($val['sp_usr_file']==""){ ?>

                                                                                        <img src="<?php echo $this->config->item('base_url')?>images/no_img.png" width="70" height="80">


                                                                                    <?php } else { ?>

                                                                                        <img src="<?php echo $this->config->item('base_url')?>user_img/<?=$val['sp_usr_file']?>" width="70" height="80">


                                                                                    <?php } ?>
                                                                                </div>
                                                                                <!-- <?php if($val['pc_role']=="4"){ ?>

                                                                         <h3 >WEB CASTING SUPERVISOR</h3>

                                                                   <?php } else if($val['pc_role']=="1"){ ?>

                                                                         <h3 >Assembly Coordinator</h3>

                                                                   <?php } else if($val['pc_role']=="3"){ ?>

                                                                         <h3 >Assembly Coordinator</h3>

                                                                   <?php } else { ?> -->

                                                                     <h3>CCTV TECHNICIAN</h3>

                                                                   <!-- <?php } ?> -->
                                                                                <!-- <div class="qr-code">
                                                                                    <img src="https://www.shopify.com/growth-tools-assets/qr-code/shopify-faae7065b7b351d28495b345ed76096c03de28bac346deb1e85db632862fd0e4.png">
                                                                                </div> -->
                                                                                <h4 style="font-size:14px;"><b>Name:</b> <?=$val['sp_name']?><br/>

                                                                                   <b> Phone:</b> <?=$val['sp_mob_number']?><br/>

                                                                                     <b> Validity:</b> 18-05-2025<br/>

                                                                                         <b>Center Code:</b> <?=$val['center_pincode'];?> <br/>
                                                                                         <b>Aadhar No:</b> <?=$val['sp_aadhar_no'];?>
                                                                                 </h4>
                                                                                 
                                                                                <img src="<?=$theme_path?>/images/auth_sign1.png" width="100" height="40" style="margin-left:170px;">
                                                                         <h4 style="font-size: 10px;  font-weight: 700;">  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Authorised Signatory</h4>
                                                                                <hr>
                                                                                 <p>&#169; I-NET Secure Labs Pvt Ltd </p> 
                                                                               

                                                                            </div>
                                                                            
                                                                        </div>
                                                                      </div> 
                                                                     
                                                                    
                                                           
                                                         <?php
                                                            $i++;
                                                         
                                                    }
                                                }
                                             ?>  
                                             </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
<script type="text/javascript">




 $("#btnPrint").on("click", function () {//$btnPrint is button which will trigger print
                var divContents = $("#printcontent").html();//div which have to print
                var printWindow = window.open('', '', 'height=700,width=900');
                printWindow.document.write('<html><head><title></title>');
                // printWindow.document.write('<link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" >');//external styles
                printWindow.document.write('<link rel="stylesheet" href="<?=$theme_path?>/css/style.css" type="text/css"/>');
                printWindow.document.write('</head><body>');
                printWindow.document.write(divContents);
                printWindow.document.write('</body></html>');
                printWindow.document.close();

                printWindow.onload=function(){
                printWindow.focus();                                         
                printWindow.print();
                printWindow.close();
                }
            });
</script>