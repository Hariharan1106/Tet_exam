  <?php
    $userdata = $this->session->userdata('logged_in');
     
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }

    // echo "<pre>users"; print_r($agc_data); exit;
?>
 <?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); ?>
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
                                            <li><span class="bread-blod">Authorization Letter</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- Single pro tab review Start-->
        <div class="single-pro-review-area mt-t-30 mg-b-15">
            <div class="container-fluid">
                <div class="row">
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="product-payment-inner-st">
                          <div class="text-right">
                                <div class="btn-group active-hook">
                                    <!-- <button class="btn btn-default"><i class="fa fa-reply"></i> Reply</button>
                                    <button class="btn btn-default"><i class="fa fa-arrow-right"></i> Forward</button> -->
                                    <button class="btn btn-default" id="agreement"><i class="fa fa-print"></i> Print</button>
                                    <button class="btn btn-default"  onclick="window.history.back();"><i class="fa fa-reply"></i> Back</button>
                                </div>
                            </div>
                            <div class="card-body A4 sheet"  id="printletterdiv">
          
              <p style="text-align: right;">
                    <a href="<?php echo $this->config->item('base_url'); ?>admin/register" class="h1"><img class="logo-icon me-3" src="<?php echo $this->config->item('base_url'); ?>images/inet_logo.png" alt="logo"></a><br/><br/>
                <strong>Date:</strong><?php echo date('d-m-Y');?>
                  </p>

                  <p style="text-align: center;"><strong><span>To Whomsoever It May Concern</span></strong>
                  </p>
                  <h3 align="center"><strong>Authorization Letter</strong>
                  </h3>
                  <p> 
                  </p>
                  <p><strong>To,</strong>
                    <br />
                    <span>The Centre Head,
                      <br />
                      Centre for Development of Advanced Computing (C-DAC),
                      <br />
                      Tidel Park, 8th Floor, “D” Block (North & South),
                      <br />
                      No. 4, Rajiv Gandhi Salai, Taramani, Chennai – 600 113.</span>
                  </p>
                  <p> 
                  </p>
                  <p><strong>State Name:</strong><span> <?php echo $agc_data[0]['state_name']; ?>
                    <br />
                    <strong>City Name:</strong> <?php echo $agc_data[0]['c_name']; ?>
                    <br />
                    <strong>Center Name:</strong> <?php echo $agc_data[0]['center_name']; ?>
                    <br />
                    <strong>Center Pin Code:</strong> <?php echo $agc_data[0]['center_pincode']; ?></span>
                  </p>
                  <p><strong>Subject:</strong><span> Authorization for CCTV Coverage & Live Streaming Execution</span>
                  </p>
                  <p><strong>Respected Sir/Madam,</strong>
                  </p>
                  <p style="text-align:justify;"><span>This letter is to bring to your kind attention that <strong>M/s. I-Net Secure Labs Private Limited</strong>, having its corporate office in Chennai, has been awarded a contract by the <strong>Centre for Development of Advanced Computing (C-DAC)</strong>, Tidel Park, Chennai, for providing <strong>CCTV coverage and live streaming services</strong> for various <strong>Computer-Based Examinations (CBE)</strong> at <strong>Government/Private Academic Institutions across India</strong> under <strong>GEM Bid No: GEM/2025/B/5866460</strong>.</span>
                  </p>
                  <p><span>As the project execution is of urgent nature due to its time-sensitive nature, we hereby <strong>authorize the following CCTV Technician</strong> to undertake the necessary work on our behalf:</span>
                  </p>
                  <ul type="disc">
                    <li><strong>Name:</strong><span> <?php echo $agc_data[0]['sp_name']; ?></span></li>
                    <li><strong>Aadhaar Number:</strong><span> <?php echo $agc_data[0]['sp_aadhar_no']; ?></span></li>
                    <li><strong>Designation:</strong> CCTV Technician</li>
                  </ul>
                  <p><span>The authorized technician will be responsible for executing the assigned tasks in accordance with the project requirements.</span>
                  </p>
                  <p><img height="110" src="<?= $theme_path ?>/images/auth_sign1.png" v:shapes="Picture_x0020_1" width="267" />
                  </p>
                   <p><strong>I-NET Secure Labs Pvt. Ltd.</strong><br/>
                
                    <span><strong>Name : Prabakar Natarajan</strong></span><br/>
                   <strong><span>Designation : Managing Partner</span></strong>
                  </p>

                  <p> <img height="150" src="<?= $theme_path ?>/images/letter_bg.png" v:shapes="Picture_x0020_1" width="1280" style="margin-left: -20px;"/> </p>

          </div><!---card-body--->  
                        </div>

                      </div>
                </div>
            </div>
        </div> 
<script type="text/javascript">
  function printData()
{
   var divToPrint=document.getElementById("printletterdiv");
   newWin= window.open("");
   newWin.document.write(divToPrint.outerHTML);
   newWin.print();
   newWin.close();
}

$('#agreement').on('click',function(){
printData();
})


</script>