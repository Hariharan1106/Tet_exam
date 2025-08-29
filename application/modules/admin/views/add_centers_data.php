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
                                    <li><span class="bread-blod">Add Centers</span>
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
                            <div class="card-body">
                                  <div class="row"> 
                                   <h3 class=" col-lg-12 text-center">ADD Details<h3> 
                                </div>
                                 <hr/>
                                  <form class="loginForm" id="loginForm" action="<?php echo $this->config->item('base_url')?>admin/add_center_data" method="post" autocomplete="off"  enctype="multipart/form-data">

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
                                    <div class="row">
                                        <div class="form-group col-lg-6">
                                             
                                                <label for="select2Single">Select State<span style="color:#F00;">*</span></label>
                                                 <select class="form-control" name="CCstate" id="CCstate">
                                                  <option value="0">Select State</option>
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
                                                <span id="CCstate_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                            </div> 
                                 
                                 
                                <div class="form-group col-lg-6">
                                    <label for="select2Single">Select City<span style="color:#F00;">*</span></label>
                                    <select class="form-control" name="CCcity" id="CCcity">
                                      <option value="0">Select City</option>
                                        
                                    </select>
                                     <span id="CCcity_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                </div>
                              </div>
                                 <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Center Code<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="examcenterCode" name="examcenterCode"
                                              placeholder="Enter Center Code"  required>
                                            <span id="examcenterCode_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Center Name<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="examcenterName" name="examcenterName"
                                              placeholder="Enter Center Name"  required>
                                            <span id="examcenterName_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                </div><!---Row--->  
                                 <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Center Address<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="examcenterAddress" name="examcenterAddress"
                                              placeholder="Enter Center Address"  required>
                                            <span id="examcenterAddress_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Center Land Mark</label>
                                            <input type="text" class="form-control" id="examcenterLandMark" name="examcenterLandMark"
                                              placeholder="Enter Land Mark"  required>
                                            <span id="examcenterLandMark_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                </div><!---Row--->  
                                 <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Center Pincode<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="examcenterPincode" name="examcenterPincode"
                                              placeholder="Enter Center Pincode"  required>
                                            <span id="examcenterPincode_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Center Map URL<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="examcenterMapURL" name="examcenterMapURL"
                                              placeholder="Enter URL"  required>
                                            <span id="examcenterMapURL_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                </div><!---Row--->  
                                 <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                             <label>Status<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="examcenterStatus" name="examcenterStatus"
                                              placeholder="Enter AFCAT / ICGCAT / New"  required>
                                            <span id="examcenterStatus_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                         
                                    </div>
                                </div><!---Row---> 
                                 <div class="row">
                                    <div class="col-lg-12">
                                        <div class="payment-adress">
                                          <button type="submit" id="register" class="btn btn-success loginbtn">Add Center</button>
                                          <!-- <button type="reset" class="btn btn-default  loginbtn">Cancel</button> -->
                                        </div>
                                    </div>
                                </div> 
                         </form>
                            </div><!---card-body--->  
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
              url:BASE_URL+"admin/get_center_data",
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
  // alert(CCcity);
   if(CCcenter=="0"){

      
       $("#user_det").hide();
       

   } else  {

        var CCcenter=$("#CCcenter").val();
        //alert(CCcity);
        $.ajax({
              url:BASE_URL+"admin/check_center_data",
              type:'POST',
              data:{ CCcenter:CCcenter },
              success:function(result)
              {
                  // alert(result);
                   if(result>=1){ 
                        
                        $("#CCcenter_err").html("Data Already Submitted for this Center..!");
                     
                   } else {

                      $("#user_det").show();
                      $("#CCcenter_err").html("");
                   }
                
              }
          }); 
    
   }
 });

function registervalidate(){

var i=0;
    var CCstate=$("#CCstate").val();
    // alert(CCstate); 
    if(CCstate==0)
    {
      $("#CCstate_err").html("Select State.");
       i=1;
    } 
    else
    {
       $("#CCstate_err").html("");
    }

    var CCcity=$("#CCcity").val();
    // alert(CCstate); 
    if(CCcity==0)
    {
      $("#CCcity_err").html("Select City.");
       i=1;
    } 
    else
    {
       $("#CCcity_err").html("");
    }
    var CCcenter=$("#CCcenter").val();
    // alert(CCstate); 
    if(CCcenter==0)
    {
      $("#CCcenter_err").html("Select Center.");
       i=1;
    } 
    else
    {
       $("#CCcenter_err").html("");
    }


    var exampleInputName=$("#exampleInputName").val();
        //alert(exampleInputName);
        var ffilter= /^[a-zA-Z.\s]{3,30}$/;
        if(exampleInputName=="" || exampleInputName==null || exampleInputName.trim().length==0)
        {
          $("#exampleInputName_err").html("Enter Name");
           i=1;
        }
        else if(!ffilter.test(exampleInputName))
        {
          $("#exampleInputName_err").html("Alphabets and Min 3 to Max 30 ");
           i=1;
        }
        else
        {
          $("#exampleInputName_err").html("");
        } //Referred Name


         var exampleInputNumber=$("#exampleInputNumber").val();
          //alert(ename);
          var mobfilter=/^[0-9]{10}$/;
          if(exampleInputNumber=="")
          {
            $("#exampleInputNumber_err").html("Enter Mobile Number");
             i=1;
          }
          else if(!mobfilter.test(exampleInputNumber))
          {
            $("#exampleInputNumber_err").html("Number and Min 10");
             i=1;
          }
          else
          {
            $("#exampleInputNumber_err").html("");
          } 


    var exampleInputEmail=$("#exampleInputEmail").val();
    var em1filter=/^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
    if(exampleInputEmail=="")
    {
      $("#exampleInputEmail_err").html("Enter Email");
       i=1;
    }
    else if(!em1filter.test(exampleInputEmail))
    {
      $("#exampleInputEmail_err").html("Enter Valid Email");
       i=1;
    }
    else
    {
      $("#exampleInputEmail_err").html("");
    }
    var exampleInputAa=$("#exampleInputAa").val();
    var em1filter=/^(?!0|1)[0-9]{12}$/;
    if(exampleInputAa=="")
    {
      $("#exampleInputAa_err").html("Enter Aadhar No.");
       i=1;
    }
    else if(!em1filter.test(exampleInputAa))
    {
      $("#exampleInputAa_err").html("Enter Valid 12-Digit Aadhar No.");
       i=1;
    }
    else
    {
      $("#exampleInputAa_err").html("");
    }
     var exampleInputfile =$("#exampleInputfile").val();
       var FileExtension = exampleInputfile.split('.')[exampleInputfile.split('.').length - 1].toLowerCase();
       //alert(FileExtension);
       var error_msg=$('#exampleInputfile_err');

       if(exampleInputfile != "")
       {
           
            if(FileExtension != "png" && FileExtension != "jpg" && FileExtension != "jpeg" && FileExtension != "pdf")
             {
              //alert("inside");
                
                 error_msg.html("Invalid file format. Only JPG or PNG or PDF files are accepted");
                  i=1;
             }
             else
               {
                    //alert("inside");
                   var size = parseFloat($("#inputPhotCopy")[0].files[0].size / 1024).toFixed(2);
                   //alert(size);
                    if((size < 50) || (size > 500))
                    // if(size > 1500)
                    {
                      error_msg.html("Please Upload file More than 50KB and Less than 500KB");
                      i=1;
                    }
                    else
                    {
                      error_msg.html("");
                    }
               } //Photo Copy
        } else {


        }

        var exampleInputPhoto =$("#exampleInputPhoto").val();
       var FileExtension = exampleInputPhoto.split('.')[exampleInputPhoto.split('.').length - 1].toLowerCase();
       //alert(FileExtension);
       var error_msg=$('#exampleInputPhoto_err');

       if(exampleInputPhoto == "")
       {
           
           error_msg.html("Upload File");
           i=1;
       }
       else  if(FileExtension != "png" && FileExtension != "jpg" && FileExtension != "jpeg")
       {
        //alert("inside");
          
           error_msg.html("Invalid File Format. Only PNG or JPG files are accepted.");
            i=1;
       }
       else
       {
            //alert("inside");
           var size = parseFloat($("#exampleInputPhoto")[0].files[0].size / 1024).toFixed(2);
           //alert(size);
            if(((size > 100)))
            // if(size > 1500)
            {
              error_msg.html("Please Upload file Less than 100KB");
              i=1;
            }
            else
            {
              error_msg.html("");
            }
       } //ESI Format
// alert(i);
if(i==1)
  {
    return false;
  }
  else
  {
    // for_loading('Loading Data Please Wait...');
    // for_response('Data Added Successfully...');
    return true;
  }


}
</script>