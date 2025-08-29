<?php
    $userdata = $this->session->userdata('logged_in');
     // echo "<pre>"; print_r($sumdata); exit;
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #006df0;
        color: #fff;
    }
    button {
        margin: 10px 0;
    }

     #message {
        margin: 15px 0;
        padding: 10px;
        font-size: 16px;
        border-radius: 5px;
        display: none;  /* Hidden initially */
    }
    .success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
    }
    .error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
    }
</style>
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
                                    <li><span class="bread-blod">Add Cameras</span>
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
                                  <!-- <form class="loginForm" id="loginForm" action="<?php echo $this->config->item('base_url')?>admin/add_camera_data" method="post" onsubmit="return registervalidate();" autocomplete="off"> -->

                                   <div id="message"></div>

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
                                <div class="form-group col-lg-6">
                                     <label for="select2Single">Select Center Name<span style="color:#F00;">*</span></label>
                                      <select class="form-control" name="CCcenter" id="CCcenter">
                                        <option value="0">Select Center</option>
                                          
                                      </select>
                                     <span id="CCcenter_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 

                                </div>
                                <div class="form-group col-lg-6">
                                     <label for="select2Single">NVR/DVR<span style="color:#F00;">*</span></label>
                                       <input type="text" class="form-control" id="exampleNVRDVRCount" name="exampleNVRDVRCount"  placeholder="Enter NVR/DVR Count" maxlength="3" required>
                                     <span id="exampleNVRDVRCount_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
 
                                </div>
                                </div>
                                <div class="row">
                                <div class="form-group col-lg-6">
                                     <label for="select2Single">Date<span style="color:#F00;">*</span></label>
                                     <input name="selected_date" id="selected_date" type="date" class="form-control" placeholder="Select Date">
                                     <span id="finish_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 

                                </div>
                                <div class="form-group col-lg-6">
                                      
 
                                </div>
                                </div>
                             <table id="dataTable" style="display:none;">
                            <thead>
                                <tr>
                                        <th>Biometric</th>
                                        <th>Frisking Area</th>
                                        <th>Server Room</th>
                                        <th>Exam Room</th>
                                        <th>Entry/Exit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Empty rows will be added here -->
                            </tbody>
                        </table>
                         <div class="row">
                            <div class="col-lg-12">
                                <div class="payment-adress">
                                  <button type="button" id="saveRows" class="btn btn-success loginbtn">Add Details</button>
                                  <!-- <button type="reset" class="btn btn-default  loginbtn">Cancel</button> -->
                                </div>
                            </div>
                        </div>
                        <!-- </form> -->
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

 $(document).ready(function () {
    $('#exampleNVRDVRCount').on('blur', function () {
        let rowCount = parseInt($('#exampleNVRDVRCount').val().trim());

        if (!isNaN(rowCount) && rowCount > 0) {
            $("#dataTable").show();

            let tbody = $('#dataTable tbody');
            tbody.empty(); // Clear previous rows

            for (let i = 0; i < rowCount; i++) {
                let emptyRow = `
                    <tr>
                        <td contenteditable="true"></td>
                        <td contenteditable="true"></td>
                        <td contenteditable="true"></td>
                        <td contenteditable="true"></td>
                        <td contenteditable="true"></td>
                    </tr>`;
                tbody.append(emptyRow);
            }
        } else {
             $("#dataTable").hide();
             $("#exampleNVRDVRCount_err").html("Please enter a valid number greater than 0");  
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

 // $('#CCcenter').on('change',function(){
 //  var CCcenter=$("#CCcenter").val();
 //  // alert(CCcity);
 //   if(CCcenter=="0"){

      
 //       $("#user_det").hide();
       

 //   } else  {

 //        var CCcenter=$("#CCcenter").val();
 //        //alert(CCcity);
 //        $.ajax({
 //              url:BASE_URL+"admin/check_center_data",
 //              type:'POST',
 //              data:{ CCcenter:CCcenter },
 //              success:function(result)
 //              {
 //                  // alert(result);
 //                   if(result>=1){ 
                        
 //                        $("#CCcenter_err").html("Data Already Submitted for this Center..!");
                     
 //                   } else {

 //                      $("#user_det").show();
 //                      $("#CCcenter_err").html("");
 //                   }
                
 //              }
 //          }); 
    
 //   }
 // });


 // Save to MySQL using AJAX
    $('#saveRows').click(function () {
        let rows = [];
        $('#dataTable tbody tr').each(function () { 
            let state = $('#CCstate').val();
            // alert(state);
            let CCcity = $('#CCcity').val();
            // alert(CCcity);
            const myArray = CCcity.split("~");
            let cid = myArray[0];
            let cname = myArray[1]; 

            let CCcenter = $('#CCcenter').val();
            // alert(CCcenter);
            const myCArray = CCcenter.split("~");
            let ccid = myCArray[0];
            let ccname = myCArray[1]; 
            let exampleNVRDVRCount = $('#exampleNVRDVRCount').val();
            let selected_date = $('#selected_date').val();
            let biometric = $(this).find('td:eq(0)').text().trim();
            let friskingarea = $(this).find('td:eq(1)').text().trim();
            let serverroom  = $(this).find('td:eq(2)').text().trim();
            let examroom = $(this).find('td:eq(3)').text().trim();
            let entryexit = $(this).find('td:eq(4)').text().trim();

            if (biometric && friskingarea && serverroom && examroom) {
                rows.push({ state: state, cid: cid, ccid: ccid, exampleNVRDVRCount: exampleNVRDVRCount, finish: selected_date, biometric: biometric, friskingarea: friskingarea, serverroom: serverroom, examroom: examroom , entryexit: entryexit });
            }
        });

        if (rows.length > 0) {
            $.ajax({
                url: BASE_URL+"admin/add_camera_data",  // CI Controller route
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(rows),
                success: function (response) {

                   // alert(response);
                    let res = JSON.parse(response);

                    if (res.status === 'success') {
                        showMessage(res.message, 'success');
                         setTimeout(function () {
                            location.reload();  // Reload the page
                        }, 5000);
                    } else {
                        showMessage(res.message, 'error');
                    }
                    //console.log(response);

                },
                error: function (xhr, status, error) {
                    showMessage('Failed to save data', 'error');
                    //console.log(error);
                }
            });
        } else {

             showMessage('No data to save!', 'error');
        }
    });


// Function to display message
    function showMessage(message, type) {
        let msgDiv = $('#message');
        msgDiv.removeClass('success error').addClass(type).text(message).slideDown();

        // Hide the message after 5 seconds
        setTimeout(function () {
            msgDiv.slideUp();
        }, 5000);
    }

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
 
 var exampleNVRDVRCount=$("#exampleNVRDVRCount").val();
          //alert(ename);
          var mobfilter=/^[0-9]$/;
          if(exampleNVRDVRCount=="" || exampleNVRDVRCount==null || exampleNVRDVRCount.trim().length==0)
          {
            $("#exampleNVRDVRCount_err").html("Enter DVR/NVR Count");
             i=1;
          }
          else if(!mobfilter.test(exampleNVRDVRCount))
          {
            $("#exampleNVRDVRCount_err").html("Enter only Numbers");
             i=1;
          }
          else
          {
            $("#exampleNVRDVRCount_err").html("");
          } 
  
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