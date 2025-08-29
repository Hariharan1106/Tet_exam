<?php
    $userdata = $this->session->userdata('logged_in');
     // echo "<pre>"; print_r($sumdata); exit;
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<?php 
  // echo "<pre>HELLO"; print_r($filters); exit;
if(isset($filters) && !empty($filters))
    {
        $CCstate=$filters['CCstate'];
        $CCcity=$filters['CCcity']; 
        $CCcenter=$filters['CCcenter']; 
        $exam_date=$filters['exam_date']; 
    }
    else
    {
        $CCstate="all"; 
        $CCcity="all";
        $CCcenter="all";
        $exam_date="";
    }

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
                                    <li><span class="bread-blod">Map Technicians</span>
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
                                   <h3 class=" col-lg-12 text-center">Map Technicians Details</h3> 
                                </div>
                                 <hr/>
                                   <form action="<?php echo $this->config->item('base_url');?>admin/map_technician_data" method="post" autocomplete="off" name="PostName">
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
                                                             <!-- <option value="<?=$st['sid']?>"><?=$st['state_name']?></option> -->
                                                              <option <?php if(isset($filters['CCstate'])){if($filters['CCstate']==$st['sid']){?> selected="selected" <?php } }?> value="<?=$st['sid']?>"><?=$st['state_name']?></option>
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
                                                <?php 
                                                    if(isset($cities) && !empty($cities)) {

                                                      foreach ($cities as $op) {
                                                        # code...
                                                        ?>
                                                       
                                                         <option <?php if(isset($filters['CCcity'])){if($filters['CCcity']==$op['cid']){?> selected="selected" <?php } }?> value="<?=$op['cid']?>"><?=$op['c_name']?></option>

                                                         <?php }
                                                        
                                                    }
                                                   
                                                ?>
                                            </select>
                                             <span id="CCcity_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                        </div>
                                   </div>  <!-----Row------>
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                            <div class="form-group">
                                                <label for="select2Single">Select Center Name<span style="color:#F00;">*</span></label>
                                                  <select class="form-control" name="CCcenter" id="CCcenter">
                                                    <option value="0">Select Center</option>
                                                     <?php 
                                                    if(isset($centers) && !empty($centers)) {

                                                      foreach ($centers as $cc) {
                                                        # code...
                                                        ?>
                                                       
                                                         <option <?php if(isset($filters['CCcenter'])){if($filters['CCcenter']==$cc['cnid']){?> selected="selected" <?php } }?> value="<?=$cc['cnid']?>"><?=$cc['center_code']?> - <?=$cc['center_name']?>- <?=$cc['center_address']?></option>

                                                         <?php }
                                                        
                                                    }
                                                   
                                                ?> 
                                                  </select>
                                                 <span id="CCcenter_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                            </div>
                                            
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                                                
                                            <div class="form-group">
                                                <label for="select2Single">Date<span style="color:#F00;">*</span></label>
                                                  <input name="exam_date" id="exam_date" type="date" class="form-control" placeholder="Select Date" value="<?php echo $exam_date; ?>">
                                                  <span id="exam_date_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span> 
                                            </div>
                                            
                                        </div>
                                        
                                    </div><!-----Row------>

                            </div><!---card-body--->  
                        </div>

                      </div>
                </div>
            </form>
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
                                    <h1>Technician <span class="table-project-n"></span> Details</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                  <!--   <div id="toolbar">
                                        <select class="form-control dt-tb">
                                            <option value="">Export Basic</option>
                                            <option value="all">Export All</option>
                                            <option value="selected">Export Selected</option>
                                        </select>
                                    </div> -->
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <th data-field="id">S.No</th>
                                                <th data-field="Checkbox">Checkbox</th>
                                                <th data-field="Technician Name">Technician Name</th>
                                                <th data-field="Technician Mobile No">Technician Mobile No</th>
                                              
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                                // echo "<pre>ps_details"; print_r($ps_details); exit;
                                              if(isset($ps_details) && !empty($ps_details))
                                              {
                                                $i =1;
                                                    foreach($ps_details as $ps)
                                                    { 


                                                      ?>
                                                       <tr>
                                                         <td scope="row"><?=$i;?></td> 
                                                         <td> <input type="checkbox" class="form-control-input checkdata"  id="puid_<?=$ps['tid']?>" name="tid" value="<?=$ps['tid']?>" required>
                                                         </td> 
                                                         <td><?=$ps['technician_name']?></td> 
                                                         <td><?=$ps['technician_mobile_no']?></td>  
                                                          
                                                       </tr>
                                                     <?php 
                                                                       
                                                           $i++;
                                                               
                                                          }
                                                      }
                                                      ?>  
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->

            </div>
        </div> 


<div class="modal fade" id="myModal" role="dialog"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header alert-secondary"  style="background: #03a9f4;color: #fff;">
           
            <h4 class="modal-title">Confirmation</h4>
             <button type="button" class="close" id="no_1">&times;</button>
          </div> 
                <div class="modal-body"> 
                <p style="text-align:center;">Are you sure you want to Map the Technician?</p> 
                <input type="hidden" name="uidno" id="uidno" >
                
               </div> 
               <div class="modal-footer">
                 <button type="button" class="btn btn-danger pull-right" id="no" style="margin-left:10px;">No</button> 
                 <button type="button" class="btn btn-success pull-right" id="yes">Yes</button> 
              </div>
                   
              
        </div> 
    </div> 
</div> 

 <div id="getCodeModal" class="modal fade" role="dialog"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header alert-secondary" style="background: #4e73df;color: #fff;">
       
        <h4 class="modal-title">Confirmation</h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
         <p id="getCode"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="javascript:window.location.reload()" data-dismiss="modal" id="close">OK</button>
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
              url:BASE_URL+"admin/get_cities_details",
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
              url:BASE_URL+"admin/get_exam_center_data_drop",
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

 $('input[type=date]').change(function () {
    this.form.submit();
});

 
$(document).on("change", "input[type='checkbox']", function () {

    var i=0;
   // alert("checkbox");
    var CCstate=$("#CCstate").val();
    if(CCstate=="0"){

        // alert("Please Select CCstate");

         $("#CCstate_err").html("Please Select State");
         $('input[type=checkbox]').prop('checked', false);
          
    } 

    if(CCcity=="0"){

        // alert("Please Select CCcity");

         $("#CCcity_err").html("Please Select City");
         $('input[type=checkbox]').prop('checked', false);
          
    }
    if(CCcenter=="0"){

        // alert("Please Select CCcity");

         $("#CCcenter_err").html("Please Select Exam Center");
         $('input[type=checkbox]').prop('checked', false);
          
    }
    var exam_date=$("#exam_date").val();
    //alert(exam_date);
    if(exam_date==""){

        // alert("Please Select Operator ID");

         $("#exam_date_err").html("Please Select Date");
         $('input[type=checkbox]').prop('checked', false);
          
    } else {

         $("#myModal").modal('show');  
         
    }

    
    var auidno=this.value;
    var auid=($(this).attr('id'));
    // alert(auidno);
    // alert(auid);
     $('#uidno').val(auidno);
    
    $('#yes').on('click', function() {

           // alert("hi");

             $("#myModal").modal('hide');  
            // $("#getCodeModal").modal('show');  

            var CCstate=$("#CCstate").val();
            var CCcity=$("#CCcity").val();
            var CCcenter=$("#CCcenter").val();
            var exam_date=$("#exam_date").val();
            var uidno=$("#uidno").val();

               $.ajax({
                  url:BASE_URL+"admin/insert_technician_details",
                  type:'POST',
                  data:{ CCstate:CCstate,CCcenter:CCcenter,CCcity:CCcity,uidno:uidno,exam_date:exam_date },
                 // data:{ AssemblyID:AssemblyID,OperatorID:OperatorID,uidno:uidno,MapCode:MapCode,PartNo:PartNo },
                  success:function(result)
                  {
                         //alert(result);
                         if(result=="Success"){

                            // $("#getresult").html(result);
                             $("#getCode").html("Technician Mapped Successfully");
                             $("#getCodeModal").modal('show');


                           } 
                            else if(result=="Already"){

                                 $("#getCode").html("Technician Details Already Mapped for the Selected Date.");
                                 $("#getCodeModal").modal('show'); 

                            } else if(result=="Fail" || result=="No") {

                                 $("#getCode").html("Failed to Map Technician. Please try again");
                                 $("#getCodeModal").modal('show'); 
                            }
                        //$("#checkquery").html(result);

                    
                  }
          });

            

            
    });

    $('#no').on('click', function() {

                //alert("helloo");
              $("#myModal").modal('hide');  
               $("input[type=checkbox]").removeAttr('checked'); // Remove checked property  
               //$('input[type=checkbox]').prop('checked', false);
             //$("#getCodeModal").modal('show');  
    });

    $('#no_1').on('click', function() {

                //alert("helloo");
              $("#myModal").modal('hide');

              $("input[type=checkbox]").removeAttr('checked'); // Remove checked property   
               //$('input[type=checkbox]').prop('checked', false);
             //$("#getCodeModal").modal('show');  
    });
  });

</script>