   <?php
    if (isset($filters) && !empty($filters)) {
        $exam_date = $filters['exam_date'];
        $c_id = $filters['c_id'];
        $center_name = $filters['center_name'];


    } else {
        $exam_date = "";
        $c_id = "";
        $center_name = "";


    }
    ?>
    <div class="d-sm-flex align-items-center justify-content-between">
        <h1 class="h3 mb-0 text-gray-800"></h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reports</li>
        </ol>
    </div>

    <div class="container card" > <!----main div start--->
        <div class="card" style="margin-left: 30px; margin-right: 30px; margin-bottom: 30px; margin-top: 20px;">
            <div class="card-header text-light" style="text-transform:uppercase; background-color: #607196;"><strong>Reports</strong></div>
            <div class="card-body">
                <br />
                <!-- Custom Styled Validation with Tooltips -->
                <form class="row g-3 needs-validation" novalidate
                    action="<?php echo $this->config->item('base_url'); ?>admin/reports" method="post" name="PostName">
                    <div class="col-md-3 position-relative">
                        <label for="validationTooltip01" class="form-label"><strong>Exam Date</strong></label>
                        <input type="date" class="form-control mt-2" id="exam_date" name="exam_date"
                            placeholder="Exam Date" value="<?php echo $exam_date; ?>">
                        <span id="exam_date_err" style="color:#F00; font-style:oblique;"></span>
                    </div>



                    <div class="col-md-3 position-relative">
                        <label for="validationTooltipUsername" class="form-label"><strong>City Name</strong></label>
                        <div class="input-group has-validation">
                            <select name="c_id" id="c_id" class="form-select mt-2">
                                <option selected value="0">Select City</option>

                                <?php
                                if (isset($city) && !empty($city)) {

                                    foreach ($city as $ct) {
                                        # code...
                                        ?>
                                        <option value="<?= $ct['cid'] ?>"><?= $ct['c_name'] ?></option>
                                    <?php }

                                }
                                ?>
                            </select>
                            <span id="c_id_err" style="color:#F00; font-style:oblique;"></span>
                        </div>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label for="validationTooltipUsername" class="form-label"><strong>Center Name</strong></label>
                        <div class="input-group has-validation">
                            <select name="center_name" id="center_name" class="form-select mt-2">
                                <option selected value="0">Select Center</option>


                            </select>
                            <span id="center_name_err" style="color:#F00; font-style:oblique;"></span>
                        </div>
                    </div>



                    <div class="col-12 text-center">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <button class="btn btn-secondary" type="reset">Reset</button>
                    </div>
                </form><!-- End Custom Styled Validation with Tooltips -->

            </div>
        </div>


        <!-- Row -->
        <div class="card" style="margin-bottom: 30px; margin-left: 30px; margin-right: 30px; margin-top: 5px;">


            <!-- <br /> -->


            <div class="card-body table-responsive">

                <!-- <table class="table table-bordered table-hover table-responsive" id="table_id"> -->
                <table class="table table-bordered table-hover" id="table_id">

                    <thead>
                        <tr>
                            <th data-priority="1">#</th>
                            <th>Name</th>
                            <th>mobile Number</th>
                            <th>Exam Date</th>
                            <th>Session</th>
                            <th>State Name</th>
                            <th>City Name</th>
                            <th>Center Code</th>
                            <th>Centre Name</th>
                            <th>Attachment</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                            //  echo "<pre>"; print_r($user_rep); exit; 
                        if (isset($user_rep) && !empty($user_rep)) {
                            $i = 1;
                            foreach ($user_rep as $ukey) {



                                if ($ukey['session'] == '1') {
                                    $sessiontype = "session-1";
                                } else if ($ukey['session'] == '2') {
                                    $sessiontype = "session-2";
                                } else {
                                    $sessiontype = "Full-Day";
                                }

                                ?>
                                <tr>
                                    <td scope="row"><?= $i; ?></td>
                                    <td><?= $ukey['name'] ?></td>
                                    <td><?= $ukey['mobile_number'] ?></td>
                                    <td><?= $ukey['exam_date'] ?> </td>
                                    <td><?= $sessiontype ?></td>
                                    <td><?= $ukey['state_name'] ?></td>
                                    <td><?= $ukey['c_name'] ?></td>
                                    <td><?= $ukey['c_code'] ?></td>
                                    <td><?= $ukey['b_name'] ?></td>
                                    <td><?= $ukey['upload'] ?></td>
                                    <td>
                                        <?php if (!empty($ukey['upload'])): ?>
                                            <a href="<?= base_url('uploads/' . $ukey['upload']) ?>" target="_blank"
                                                title="View File">
                                                <i class="bi bi-eye fs-4"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">No File</span>
                                        <?php endif; ?>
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



<script type="text/javascript">
          $(document).ready(function() {
            $('#table_id').DataTable({

                dom: 'Bfrtip',
                responsive: true,
                pageLength: 25,
                // lengthMenu: [0, 5, 10, 20, 50, 100, 200, 500],

                buttons: [
                     'copy','csv','excel'
                ]

            });
        });


        var BASE_URL = '<?php echo $this->config->item('base_url'); ?>';



        $('#c_id').on('change', function () {
            var c_id = $(this).val();
            console.log("1:", c_id);

            if (c_id !== "0") {
                $.ajax({
                    url: BASE_URL + "admin/get_center_datas",
                    type: 'POST',
                    data: { c_id: c_id },
                    success: function (result) {
                        $('#center_name').html(result);
                    }
                });
            } else {
                $('#center_name').html('<option value="0">Select Center</option>');
            }
        });

    </script>