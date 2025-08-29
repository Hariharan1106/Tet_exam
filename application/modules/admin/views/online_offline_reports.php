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
                                <li><span class="bread-blod">Online Offline Details</span>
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
                                                <th data-field="Exam Date">Exam Date</th>
                                                <th data-field="Total Cameras">Total Cameras</th>
                                                <th data-field="Total Online Cameras">Total Online Cameras</th>
                                                <th data-field="Total Offline Cameras">Total Offline Cameras</th>
                                                <th data-field="Entry Date">Entry Date</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                               // echo "<pre>onoffdata"; print_r($onoffdata); exit;
                                              if(isset($onoffdata) && !empty($onoffdata))
                                              {
                                                $i =1;
                                                    foreach($onoffdata as $onoff)
                                                    { 


                                                      ?>
                                                       <tr>
                                                            <td scope="row"><?=$i;?></td> 
                                                            <td><?=$onoff['state_name']?></td> 
                                                            <td><?=$onoff['c_name']?></td> 
                                                            <td><?=$onoff['center_code']?></td> 
                                                            <td><?=$onoff['center_name']?></td>
                                                            <td><?=$onoff['exam_date']?></td>  
                                                            <td><?=$onoff['total_count']?></td> 
                                                            <td><?=$onoff['online_count']?></td> 
                                                            <td><?=$onoff['offline_count']?></td> 
                                                            <td><?=date("d-m-Y H:m:s", strtotime($onoff['CreationTs']));?></td>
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