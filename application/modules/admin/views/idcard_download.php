<?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); 
$t = time(); $cur_time = date("Y-m-d",$t);?>
 
<link href="<?=$theme_path?>/css/style.css" rel="stylesheet">

<style type="text/css">

    
    @media print{
    #accordionSidebar {
        display: none !important; 
    }
     #btnPrint {
        display: none !important; 
    }
     .credits {
        display: none !important; 
    }

    .id-card-holder {
            width: 310px;
            padding: 13px;
             margin: 10px auto;
            background-color: #004aad;
            border-radius: 5px;
            position: relative;
        }
      /*  .id-card-holder:after {
            content: '';
            width: 7px;
            display: block;
            background-color: #0a0a0a;
            height: 100px;
            position: absolute;
            top: 105px;
            border-radius: 0 5px 5px 0;
        }*/
       /* .id-card-holder:before {
            content: '';
            width: 7px;
            display: block;
            background-color: #0a0a0a;
            height: 100px;
            position: absolute;
            top: 105px;
            left: 222px;
            border-radius: 5px 0 0 5px;
        }*/
        .id-card {
            
            background-color: #fdfafa;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 1.5px 0px #b9b9b9;
        }
        .id-card img {
            margin: 0 auto;
        }
        .header img {
            width: 50px;
            height: 50px;
/*            margin-top: 15px;*/
        }
        .photo img {
            width: 80px;
             height: 80px;
            margin-top: 15px;
        }
        h2 {
           font-size: 15px;
           font-weight: 900;
           
        }
        h3 {
            font-size: 15px;
            margin: 2.5px 0;
            font-weight: 900;
           /* background: #004aad;
            margin: 5px 0;
            padding: 5px;
            color: #fff;
            border-radius: 10px;*/
        }
        .qr-code img {
            width: 50px;
        }
        p {
            font-size: 12px;
            margin: 2px;
        }
        .id-card-hook {
            background-color: #000;
            width: 70px;
            margin: 0 auto;
            height: 15px;
            border-radius: 5px 5px 0 0;
        }
        .id-card-hook:after {
            content: '';
            background-color: #d7d6d3;
            width: 47px;
            height: 6px;
            display: block;
            margin: 0px auto;
            position: relative;
            top: 6px;
            border-radius: 4px;
        }
        .id-card-tag-strip {
            width: 45px;
            height: 40px;
            background-color: #0950ef;
            margin: 0 auto;
            border-radius: 5px;
            position: relative;
            top: 9px;
            z-index: 1;
            border: 1px solid #0041ad;
        }
        .id-card-tag-strip:after {
            content: '';
            display: block;
            width: 100%;
            height: 1px;
            background-color: #c1c1c1;
            position: relative;
            top: 10px;
        }
        .id-card-tag {
            width: 0;
            height: 0;
            border-left: 100px solid transparent;
            border-right: 100px solid transparent;
            border-top: 100px solid #0958db;
            margin: -10px auto -30px auto;
        }
        .id-card-tag:after {
            content: '';
            display: block;
            width: 0;
            height: 0;
            border-left: 50px solid transparent;
            border-right: 50px solid transparent;
            border-top: 100px solid #d7d6d3;
            margin: -10px auto -30px auto;
            position: relative;
            top: -130px;
            left: -50px;
        }
        
}

</style>
<div class="container-fluid">


<div class="print_use panel-footer">
  <div class="row">
    <div class="col-sm-9 col-sm-offset-5">
       <input class="btn btn-success" type="button" id="btnPrint" value="Print ID Cards" onclick="window.print()" >
       <!-- <input class="btn btn-success" type="button" id="btnPrint" value="Print ID Cards" > -->
    </div>
  </div>
</div>
<div class="panel panel-default printdiv" id="printcontent" style="border:0px solid #000;">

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
                                                                                    <img src="<?php echo $this->config->item('base_url')?>images/inet_logo.png" width="70" height="60">
                                                                                </div>
                                                                                <h2>COMPUTER - BASED EXAMINATION CCTV SURVEILLANCE - 2025<br/><?=$val['state_name']?>, <?=$val['c_name']?></h2>
                                                                                <div class="photo" style="margin:5px;">
                                                                                    <?php if($val['sp_usr_file']==""){ ?>

                                                                                        <img src="<?php echo $this->config->item('base_url')?>images/no_img.png">


                                                                                    <?php } else { ?>

                                                                                        <img src="<?php echo $this->config->item('base_url')?>user_img/<?=$val['sp_usr_file']?>">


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
                                                                                <h4 style="font-size:16px;"><b>Name:</b> <?=$val['sp_name']?><br/>

                                                                                   <b> Phone:</b> <?=$val['sp_mob_number']?><br/>

                                                                                     <b> Validity:</b> 18-05-2025<br/>

                                                                                         <b>Center Code:</b> <?=$val['center_pincode'];?> <br/>
                                                                                         <b>Aadhar No:</b> <?=$val['sp_aadhar_no'];?>
                                                                                 </h4>
                                                                                 
                                                                                <img src="<?=$theme_path?>/images/auth_sign1.png" width="100" height="50" style="margin-left:170px;">
                                                                         <h4 style="font-size: 10px;  font-weight: 700;">  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Authorised Signatory</h4>
                                                                                <hr>
                                                                                 <p>&#169; I-NET Secure Labs Pvt Ltd </p> 
                                                                               

                                                                            </div>
                                                                            
                                                                        </div>
                                                                      </div> 
                                                                      <br/>
                                                                      <br/>
                                                                    
                                                           
                                                         <?php
                                                            $i++;
                                                         
                                                    }
                                                }
                                             ?>  
                                             </div>

</div>
 
</div>

<script type="text/javascript">


$("#btnPrint").on("click", function () {

                //     html2canvas(document.getElementById("printcontent")).then(function (canvas) {                   
                //    var anchorTag = document.createElement("a");
                //     document.body.appendChild(anchorTag);
                //     document.getElementById("previewImg").appendChild(canvas);
                //     anchorTag.download = "filename.jpg";
                //     anchorTag.href = canvas.toDataURL();
                //     anchorTag.target = '_blank';
                //     anchorTag.click();
                // });
            var divContents = $("#printcontent").html();
            var printWindow = window.open('', '', 'height=400,width=800');
            printWindow.document.write('<html><head><title>DIV Contents</title>');
            // printWindow.document.write('<link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" >');//external styles
            printWindow.document.write('<link rel="stylesheet" href="<?=$theme_path?>/css/style.css" type="text/css"/>');
           
            printWindow.document.write('</head></head><body >');
            printWindow.document.write(divContents);
            printWindow.document.write('</body></html>');
            //window.print(); 
            printWindow.document.close();
           // window.print(); 
        });

</script>