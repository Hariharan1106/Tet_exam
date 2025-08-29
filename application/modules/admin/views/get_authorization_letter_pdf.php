  <?php
    $userdata = $this->session->userdata('logged_in');
     
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }

    // echo "<pre>users"; print_r($agc_data); exit;
?>
 <?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); ?>
 <style type="text/css">
   
   @page { size: A4 }
 
 </style>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800"></h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Home</li>
      <li class="breadcrumb-item">Registration</li>
      <li class="breadcrumb-item active" aria-current="page">Authorization Letter</li>
    </ol>
  </div>
   <div class="row">
      <div class="col-lg-12">
        <!-- Form Basic -->
        <div class="card mb-4">
         <!--  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Authorization Letter</h6> 
          </div> -->
            <br/>
                <div class="col-12">
                  <!-- <a href="invoice-print.html" rel="noopener" target="_blank" class="btn btn-default"><i class="fas fa-print"></i> Print</a> -->
                     <button type="button" class="btn btn-success float-right" id="back"  onclick="window.history.back();"><i class="fas fa-reply"></i> Back
                        </button>
                           <button type="button" class="btn btn-primary float-right"   id="agreement" style="margin-right: 5px;">
                          <i class="fas fa-download"></i> Print
                        </button>  
                </div>
             
          <hr>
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
        </div> <!---PDF FOrm--->

       
      </div>
 
</div><!--Row--->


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