 <?php
    $userdata = $this->session->userdata('logged_in');
     
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }
?>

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
                                <li><span class="bread-blod">View Center Details</span>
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
                                    <h1>Exam <span class="table-project-n">Center</span> Details</h1>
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
                                                <th data-field="SNo">ID</th>
                                                <th data-field="State">State</th>
                                                <th data-field="City">City</th>
                                                <th data-field="Center Code">Center Code</th>
                                                <th data-field="Center Name">Center Name</th>
                                                <th data-field="Center Address">Center Address</th>
                                                <th data-field="Center Pincode">Center Pincode</th>
                                                <th data-field="Center URL">Center URL</th>
                                                <th data-field="Status">Status</th>
                                             </tr>
                                        </thead>
                                        <tbody>
                                                <?php
                                              // echo "<pre>examdata"; print_r($examdata); exit;
                                              if(isset($examdata) && !empty($examdata))
                                              {
                                                $i =1;
                                                    foreach($examdata as $exd)
                                                    { 


                                                      ?>
                                                       <tr>
                                                         <td scope="row"><?=$i;?></td> 
                                                         <td><?=$exd['state_name']?></td> 
                                                         <td><?=$exd['c_name']?></td> 
                                                         <td><?=$exd['center_code']?></td> 
                                                         <td><?=$exd['center_name']?></td> 
                                                         <td><?=$exd['center_address']?></td> 
                                                        <td><?=$exd['center_pincode']?></td> 
                                                        <td><a href="<?=$exd['center_mapurl']?>" target="_blank"><?=$exd['center_mapurl']?></a></td>  
                                                        <td><?=$exd['exam_type_status']?></td>  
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
        