<?php
    $userdata = $this->session->userdata('logged_in');
     // echo "<pre>"; print_r($sumdata); exit;
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }
?>
<div class="breadcome-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="breadcome-list">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <ul class="breadcome-menu">
                                    <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Add Online/Offline Data</span>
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
                             <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1>Add <span class="table-project-n">Online Offline</span> Data</h1>
                                </div>
                            </div>
                             <div class="tab-content custom-product-edit"> 
                                 <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="review-content-section">
                                                <div id="dropzone1" class="pro-ad">
                                                    <?php 
                                                     if($this->session->flashdata('true')){
                                                   ?>
                                                     <div class="alert alert-success"> 
                                                       <?php  echo $this->session->flashdata('true'); ?>
                                                      </div>
                                                  <?php    
                                                  } else if($this->session->flashdata('err')){
                                                  ?>
                                                   <div class = "alert alert-danger">
                                                     <?php echo $this->session->flashdata('err'); ?>
                                                   </div>
                                                  <?php } ?>
                                                    <form action="<?php echo $this->config->item('base_url')?>admin/insert_onlineoffline_data" method="post"  class="dropzone dropzone-custom needsclick add-professors" autocomplete="off" id="demo1-upload">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                 <div class="form-group">
                                                                    <label for="select2Single">State<span style="color:#F00;">*</span></label>
                                                                    <select  name="CCstate" id="CCstate" class="form-control">
                                                                            <option value="none" selected="" disabled="">Select State</option>
                                                                            <?php
                                                                             if(isset($stat) && !empty($stat)) {

                                                                                foreach ($stat as $st) {
                                                                                  # code...
                                                                                  ?>
                                                                                     <option value="<?=$st['sid']?>"><?=$st['state_name']?></option>
                                                                                  <?php }
                                                                                  
                                                                              }
                                                                            ?>     
                                                                        </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                                                <div class="form-group">
                                                                    <label for="select2Single">City<span style="color:#F00;">*</span></label>
                                                                     <select class="form-control" name="CCcity" id="CCcity">
                                                                          <option value="0">Select City</option> 
                                                                        </select>
                                                                </div>
                                                                
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                                                <div class="form-group">
                                                                    <label for="select2Single">Date<span style="color:#F00;">*</span></label>
                                                                      <input name="finish" id="finish" type="text" class="form-control" placeholder="Select Date">
                                                                </div>
                                                                
                                                            </div>
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                                                <div class="form-group">
                                                                    <label for="select2Single">Center Name<span style="color:#F00;">*</span></label>
                                                                       <select class="form-control" name="CCcenter" id="CCcenter">
                                                                        <option value="0">Select Center</option>
                                                                          
                                                                      </select>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                                                <div class="form-group">
                                                                    <label for="select2Single">Total Camera Count<span style="color:#F00;">*</span></label>
                                                                      <input name="TotalCameraCount" id="TotalCameraCount" type="text" class="form-control" placeholder="Total Camera Count" readonly>
                                                                </div>
                                                                
                                                            </div>
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                                                <div class="form-group">
                                                                    <label for="select2Single">Online Count<span style="color:#F00;">*</span></label>
                                                                     <input name="TotalOnlineCameraCount" id="TotalOnlineCameraCount" type="text" class="form-control" placeholder="Online Count">  
                                                                </div>
                                                                
                                                            </div>
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                                                <div class="form-group">
                                                                    <label for="select2Single">Offline Count<span style="color:#F00;">*</span></label>
                                                                     <input name="TotalOfflineCameraCount" id="TotalOfflineCameraCount" type="text" class="form-control" placeholder="Offline Count" readonly>  
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="payment-adress">
                                                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
 
        
 <script type="text/javascript">
            var BASE_URL = '<?php echo $this->config->item('base_url');?>';
       $('#CCstate').on('change',function()  {
      var CCstate=$("#CCstate").val();
      // alert(CCstate);
        $.ajax({
              url:BASE_URL+"admin/get_cities",
              type:'POST',
              data:{ CCstate:CCstate },
              success:function(result)
              {
                    // alert(result);
                   if(CCstate>=1){

                        $("#CCcity").html(result);
                    
                    
                   }
                
              }
          });
      
    });

$('#CCcity').on('change',function(){
 

       var CCcity=$("#CCcity").val();
        //alert(CCcity);
        $.ajax({
              url:BASE_URL+"admin/get_exam_center_data",
              type:'POST',
              data:{ CCcity:CCcity },
              success:function(result)
              {
                 // alert(result);
                   if(CCcity!=""){

                        $("#CCcenter").html(result);
                    
                    
                   }
                
              }
          }); 
 });

$('#CCcenter').on('change',function(){
 
       var CCcenter=$("#CCcenter").val();
       var sel_date=$("#finish").val();
        //alert(CCcity);
        $.ajax({
              url:BASE_URL+"admin/get_exam_camera_counts",
              type:'POST',
              data:{ CCcenter:CCcenter, sel_date:sel_date },
              success:function(result)
              {
                // alert(result);
                   if(CCcenter!=""){

                        $("#TotalCameraCount").val(result);
                    
                    
                   }
                
              }
          }); 
 });

$('#TotalOnlineCameraCount').on('blur',function(){
 
       var TotalCameraCount=$("#TotalCameraCount").val();
       var TotalOnlineCameraCount=$("#TotalOnlineCameraCount").val();
        //alert(TotalOnlineCameraCount);
        var input1 = parseInt($('#TotalCameraCount').val());
        // alert(input1);
        var input2 = parseInt($('#TotalOnlineCameraCount').val());
        $("#TotalOfflineCameraCount").val(input1 - input2);
                    
                    
    
 });

</script>