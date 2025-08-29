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
                                <li><span class="bread-blod">Camera Details</span>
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
                                    <h1>Camera <span class="table-project-n">Data</span></h1>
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
                                                <th data-field="NVR/DVR">NVR/DVR</th>
                                                <th data-field="Biometric">Biometric</th>
                                                <th data-field="Frisking Area">Frisking Area</th>
                                                <th data-field="Server Room">Server Room</th>
                                                <th data-field="Exam Room">Exam Room</th>
                                                <th data-field="Entry Exit">Entry/Exit</th>
                                                <th data-field="Total">Total</th>
                                                <th data-field="Entry Date">Entry Date</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                              // echo "<pre>camdata"; print_r($camdata); exit;
                                              if(isset($camdata) && !empty($camdata))
                                              {
                                                $i =1;
                                                    foreach($camdata as $cam)
                                                    { 


                                                      ?>
                                                       <tr>
                                                         <td scope="row"><?=$i;?></td> 
                                                          <td><?=$cam['state_name']?></td> 
                                                         <td><?=$cam['c_name']?></td> 
                                                         <td><?=$cam['center_pincode']?></td> 
                                                         <td><?=$cam['center_name']?></td> 
                                                         <td><?=$cam['nvrdvr_count']?></td> 
                                                        <td><?=$cam['biocam_count']?></td> 
                                                        <td><?=$cam['friskcam_count']?></td> 
                                                        <td><?=$cam['servercam_count']?></td> 
                                                        <td><?=$cam['examcam_count']?></td>  
                                                        <td><?=$cam['entryexitcam_count']?></td>  
                                                        <td><?= (int)$cam['servercam_count'] + (int)$cam['biocam_count'] + (int)$cam['friskcam_count'] + (int)$cam['examcam_count'] + (int)$cam['entryexitcam_count']?></td>  
                                                        <td><?=date("d-m-Y H:m:s", strtotime($cam['CreationTs']));?></td>  
                                                        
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