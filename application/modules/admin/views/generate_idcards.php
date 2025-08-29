  <?php
    $userdata = $this->session->userdata('logged_in');
     
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }

    // echo "<pre>users"; print_r($agc_data); exit;
?>
 <?php $theme_path = $this->config->item('theme_locations').$this->config->item('active_template'); ?>

 <div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800"></h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Home</li>
      <li class="breadcrumb-item">Registration</li>
      <li class="breadcrumb-item active" aria-current="page">ID Cards</li>
    </ol>
  </div>

    <!-- Row -->
          <div class="row">
        
            <!-- DataTable with Hover -->
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Registered Users</h6>
                </div>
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
                                        
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>#</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Center Details</th>
                        <!-- <th>Center Address</th> -->
                        <th>Name</th>
                        <th>Mobile Number</th>
                        <!-- <th>Email ID</th> -->
                        <th>Aadhar No</th>
                        <th>Aadhar File</th>
                        <th>Image</th>
                      </tr>
                    </thead>
                    <!-- <tfoot>
                      <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Office</th>
                        <th>Age</th>
                        <th>Start date</th>
                        <th>Salary</th>
                      </tr>
                    </tfoot> -->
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
                                        <td><?=$val['center_pincode'].' - '.$val['center_name']?></td> 
                                        <!-- <td><?=$val['center_address']?></td>  -->
                                        <td><?=$val['sp_name']?></td> 
                                        <td><?=$val['sp_mob_number']?></td> 
                                        <!-- <td><?=$val['sp_email']?></td>  -->
                                        <td><?=$val['sp_aadhar_no']?></td> 
                                        <td> 
                                           <?php if($val['sp_aadhar_file']!=""){?>

                                              <div class="btn-group btn-group-sm">
                                                  <a href="<?php echo $this->config->item('base_url')?>user_doc/<?=$val['sp_aadhar_file']?>"  download class="btn bg-gray"><i class="fas fa-eye"></i></a>
                                                 </div>
                                          <?php } else { ?>

                                                <i class="fas fa-times"></i>
                                          <?php  } ?>


                                        </td> <td> 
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
          <!--Row-->



  <!-- Page level custom scripts -->
  <script>
    $(document).ready(function () {
      $('#dataTable').DataTable(); // ID From dataTable 
      $('#dataTableHover').DataTable(); // ID From dataTable with Hover
    });
  </script>