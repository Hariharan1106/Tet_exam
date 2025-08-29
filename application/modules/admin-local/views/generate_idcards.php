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
                                            <li><span class="bread-blod">Generate ID Cards</span>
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
                                     <form action="<?php echo $this->config->item('base_url');?>admin/get_idcard_print" method="post">
                                                <div class="form-group row">
                                                     <div class="col-sm-10">

                                                        <!-- <div id="getresult"></div> -->
                                                         <input type="hidden" id="AssId" name="AssId" value="<?php echo $AssemblyID; ?>">
                                                     </div> <!---col-1--->
                                                     <div class="col-sm-2">
                                                        <button type="submit" class="btn btn-danger" > Preview ID cards</button>
                                                     </div>
                                                     <!-- <div class="col-sm-4">
                                                        
                                                     </div> -->
                                                 </div>
                                             </form>
                                        
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <div id="toolbar">
                                        <select class="form-control dt-tb">
                                          <option value="">Export Basic</option>
                                          <option value="all">Export All</option>
                                          <option value="selected">Export Selected</option>
                                        </select>
                                    </div>
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                <th data-field="id">ID</th>
                                                <th data-field="State">State</th>
                                                <th data-field="City">City</th>
                                                <th data-field="CenterCode">Center Code</th>
                                                <th data-field="CenterName">Center Name</th>
                                                <th data-field="Name">Name</th>
                                                <th data-field="Mobile">Mobile Number</th>
                                                <th data-field="EmailID">Email ID</th>
                                                <th data-field="AadharNo">Aadhar No</th>
                                                <!-- <th data-field="AadharFile">Authorization Letter</th> -->
                                                <th data-field="Image">Image</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                             // echo "<pre>"; print_r($regsdata); exit;
                                              if(isset($regsdata) && !empty($regsdata))
                                              {
                                                $i =1;
                                                    foreach($regsdata as $val)
                                                    { 


                                                      ?>
                                                       <tr>
                                                         <td scope="row"><?=$i;?></td> 
                                                          <td><?=$val['state_name']?></td> 
                                                         <td><?=$val['c_name']?></td> 
                                                         <td><?=$val['center_pincode']?></td> 
                                                         <td><?=$val['center_name']?></td> 
                                                         <td><?=$val['sp_name']?></td> 
                                                        <td><?=$val['sp_mob_number']?></td> 
                                                        <td><?=$val['sp_email']?></td> 
                                                        <td><?=$val['sp_aadhar_no']?></td> 
                                                         
                                                         <td> 
                                                           <?php if($val['sp_usr_file']!=""){?>

                                                              <div class="btn-group btn-group-sm">
                                                                  <a href="<?php echo $this->config->item('base_url')?>user_img/<?=$val['sp_usr_file']?>"  download class="btn bg-gray"><i class="fas fa-eye"></i></a>
                                                                 </div>
                                                          <?php } else { ?>

                                                                <i class="fas fa-times"></i>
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