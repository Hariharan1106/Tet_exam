<!doctype html>
<html class="no-js" lang="">

<head>
     <?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Register | TNPSC</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon
        ============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
    <!-- Google Fonts
        ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/bootstrap.min.css">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/font-awesome.min.css">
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
    <!-- meanmenu icon CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/meanmenu.min.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/main.css">
    <!-- educate icon CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/educate-custon-icon.css">
    
    
    <!-- touchspin CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/touchspin/jquery.bootstrap-touchspin.min.css">
    
    <!-- forms CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/form/themesaller-forms.css">
    
    <!-- select2 CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/select2/select2.min.css">
    <!-- chosen CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/chosen/bootstrap-chosen.css">
    
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/style.css">
    <!-- responsive CSS
        ============================================ -->
    <link rel="stylesheet" href="<?=$theme_path?>/assets/css/responsive.css">
    <!-- modernizr JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
    
             <div class="error-pagewrap">
        <div class="error-page-int">
            <!-- <div class="text-center custom-login">
                <h3>Registration</h3>
                <p>This is the best app ever!</p>
            </div> -->
            <div class="content-error">
                <div class="hpanel">
                    <div class="panel-body">
                       <div class="row">
                               <div class="m-b-md custom-login">
                                <h3> <div class=" col-lg-12 text-center">
                                       <img src="<?php echo $this->config->item('base_url'); ?>images/inet_logo.png" alt="CDAC-2025" width="100" height="70">
                                    </div> <hr/>
                                </h3>
                               </div>
                              
                               <h3 class=" col-lg-12 text-center">REGISTER YOUR DETAILS<h3> 
                            </div>
                             <hr/>
                        <form class="loginForm" id="loginForm" action="<?php echo $this->config->item('base_url')?>admin/add_reg_data" method="post" autocomplete="off"  enctype="multipart/form-data">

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
                                    <div class="">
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
                                <div class="form-group col-lg-12">
                                     <label for="select2Single">Select Center Name<span style="color:#F00;">*</span></label>
                                      <select class="form-control" name="CCcenter" id="CCcenter">
                                        <option value="0">Select Center</option>
                                          
                                      </select>
                              <span id="CCcenter_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 

                                </div>
                                <div class="form-group col-lg-6">
                                    <label>Name<span style="color:#F00;">*</span></label>
                                    <input type="text" class="form-control" id="exampleInputName" name="exampleInputName"
                                      placeholder="Enter Name" required>
                                    <span id="exampleInputName_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                </div>
                                <div class="form-group col-lg-6">
                                     <label>Mobile Number<span style="color:#F00;">*</span></label>
                                  <input type="text" class="form-control" id="exampleInputNumber" name="exampleInputNumber"
                                    placeholder="Enter Mobile Number" maxlength="10" required>
                                     <span id="exampleInputNumber_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
                                </div>
                                <div class="form-group col-lg-12">
                                    <label>Email<span style="color:#F00;">*</span></label>
                                <input type="text" class="form-control" id="exampleInputEmail" name="exampleInputEmail"
                                  placeholder="Enter Email ID" required>
                                    <span id="exampleInputEmail_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
                                </div>
                                 <div class="">
                                        <div class="form-group col-lg-6">
                                             
                                                 <label>Aadhar No<span style="color:#F00;">*</span></label>
                                            <input type="text" class="form-control" id="exampleInputAa" name="exampleInputAa"
                                              placeholder="Enter Aadhar Number" maxlength="12" required>
                                            <span id="exampleInputAa_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>

                                            </div> 
                                 
                                 
                                <div class="form-group col-lg-6">
                                     <label for="select2Single">Upload Aadhar</label>
                                         <input type="file" class="form-control" id="exampleInputfile" name="exampleInputfile" >  
                                        <span id="exampleInputfile_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>

                                </div>
                              </div>
                                <div class="form-group col-lg-12">
                                     <label>Upload Photo<span style="color:#F00;">*</span></label>
                                   <input type="file" class="form-control" id="exampleInputPhoto" name="exampleInputPhoto" required>
                                    <span id="exampleInputPhoto_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
                                </div>
                               <!--  <div class="checkbox col-lg-12">
                                    <input type="checkbox" class="i-checks" checked> Sigh up for our newsletter
                                </div> -->
                            
                             <div class="form-group col-lg-12 text-center">
                                <button type="submit" class="btn btn-success btn-block loginbtn">Register</button>
                                <button type="reset" class="btn btn-secondary btn-block loginbtn">Cancel</button>
                              </div>
                              <br/>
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
    
    
    <!-- scrollUp JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/jquery.scrollUp.min.js"></script>
      
    <!-- chosen JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/chosen/chosen.jquery.js"></script>
    <script src="<?=$theme_path?>/assets/js/chosen/chosen-active.js"></script>
    <!-- select2 JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/select2/select2.full.min.js"></script>
    <script src="<?=$theme_path?>/assets/js/select2/select2-active.js"></script>
   
    <!-- tab JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/tab.js"></script>
    <!-- plugins JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/plugins.js"></script>
    <!-- main JS
        ============================================ -->
    <script src="<?=$theme_path?>/assets/js/main.js"></script>
     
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
</body>

</html>