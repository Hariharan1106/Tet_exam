<?php
    $userdata = $this->session->userdata('logged_in');
     // echo "<pre>"; print_r($sumdata); exit;
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }
?>
 
<?php 
  // echo "<pre>HELLO"; print_r($filters); exit;
if(isset($filters) && !empty($filters))
    {
        $exam_date=$filters['exam_date']; 
    }
    else
    {
       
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
                                    <li><span class="bread-blod">Mapped Centers</span>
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
                                   <h3 class=" col-lg-12 text-center">Mapped Center Details</h3> 
                                </div>
                                 <hr/>
                                   <form action="<?php echo $this->config->item('base_url');?>admin/get_center_certificate_details" method="post" autocomplete="off" name="PostName">
                                     
                                    <div class="row">
                                        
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
                                    <h1>Certificate <span class="table-project-n"></span> Details</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                  <div id="toolbar">
                                        <select class="form-control dt-tb">
                                            <option value="">Export Basic</option>
                                            <option value="all">Export All</option>
                                            <!-- <option value="selected">Export Selected</option> -->
                                        </select>
                                    </div>
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <th data-field="id">S.No</th>
                                                <th data-field="State">State</th>
                                                <th data-field="City">City</th>
                                                <th data-field="Center Code">Center Code</th>
                                                <th data-field="Center Name">Center Name</th>
                                                <th data-field="Center Address">Center Address</th>
                                                <th data-field="Center Pincode">Center Pincode</th>
                                                <th data-field="Exam Date">Exam Date</th>
                                                <th data-field="Certificate">Certificate</th>
                                              
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                             // echo "<pre>examdata"; print_r($examdata); exit;
                                              if(isset($examdata) && !empty($examdata))
                                              {
                                                $i =1;
                                                    foreach($examdata as $ps)
                                                    { 


                                                      ?>
                                                       <tr>
                                                         <td scope="row"><?=$i;?></td>  
                                                         <td><?=$ps['state_name']?></td> 
                                                         <td><?=$ps['c_name']?></td>  
                                                         <td><?=$ps['center_code']?></td>  
                                                         <td><?=$ps['center_name']?></td>  
                                                         <td><?=$ps['center_address']?></td>  
                                                         <td><?=$ps['center_pincode']?></td>  
                                                         <td><?=$ps['exam_date']?></td>  
                                                         <td> 
                                                             
                                                             <?php if($ps['cert_file']!=""){?>

                                                                     
                                                                    <a href="<?php echo $this->config->item('base_url')?>starcrt/<?=$ps['cert_file']?>"  download> <button type="button" class="btn btn-custon-four btn-primary btn-sm"><i class="fa fa-eye edu-home-admin" aria-hidden="true"></i> View</button></a>
                                                                     
                                                             <?php } else { ?>

                                                                  <?php echo "-";?>

                                                            <?php  } ?>


                                                         </td>  
                                                          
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

  
</script>