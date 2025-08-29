


__________________________________________________________________________________________________________




<!doctype html>
<html class="no-js" lang="">

<head>
    <?php $theme_path = $this->config->item('theme_locations') . $this->config->item('active_template'); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- <title>I NET | TET EXAM 2024</title> -->
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon
        ============================================ -->
    <!-- <link rel="shortcut icon" type="image/x-icon"  href="<?= $theme_path ?>/images/favicon.ico"> -->

    <link rel="shortcut icon" type="image/x-icon" href="<?= $theme_path ?>/images/favicon.png">

    <!-- Google Fonts
        ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/bootstrap.min.css">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/font-awesome.min.css">
    <!-- owl.carousel CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/owl.carousel.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/owl.theme.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/owl.transitions.css">
    <!-- animate CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/animate.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/normalize.css">
    <!-- meanmenu icon CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/meanmenu.min.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/main.css">
    <!-- educate icon CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/educate-custon-icon.css">


    <!-- touchspin CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/touchspin/jquery.bootstrap-touchspin.min.css">

    <!-- forms CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/form/themesaller-forms.css">

    <!-- select2 CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/select2/select2.min.css">
    <!-- chosen CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/chosen/bootstrap-chosen.css">

    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/style.css">
    <!-- responsive CSS
        ============================================ -->
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/responsive.css">
    <!-- modernizr JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/vendor/modernizr-2.8.3.min.js"></script>

    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/buttons.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- jQuery CDN (version 3.7.1) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- datatable js -->

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">


    <!-- <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= $theme_path ?>/assets/css/buttons.dataTables.min.css"> -->

<!-- <style>
    #table_id thead th {
    background-color: #607196;
    color: #fff;
    text-transform: uppercase;
} -->
</style>

</head>

<body>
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

    <div class="container card" style="background-color:#E8E9ED;"> <!----main div start--->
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


            <br />


            <div class="card-body table-responsive">

                <!-- <table class="table table-bordered table-hover table-responsive" id="table_id"> -->
                <table class="table table-bordered table-hover datatables" id="table_id">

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
    </div> <!----main div end--->

    <!--Row-->

    <!-- jquery
        ============================================ -->
    <!-- <script src="<?= $theme_path ?>/assets/js/vendor/jquery-1.12.4.min.js"></script> -->
    <!-- bootstrap JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/bootstrap.min.js"></script>
    <!-- wow JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/wow.min.js"></script>


    <!-- scrollUp JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/jquery.scrollUp.min.js"></script>

    <!-- chosen JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/chosen/chosen.jquery.js"></script>
    <script src="<?= $theme_path ?>/assets/js/chosen/chosen-active.js"></script>
    <!-- select2 JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/select2/select2.full.min.js"></script>
    <script src="<?= $theme_path ?>/assets/js/select2/select2-active.js"></script>

    <!-- tab JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/tab.js"></script>
    <!-- plugins JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/plugins.js"></script>
    <!-- main JS
        ============================================ -->
    <script src="<?= $theme_path ?>/assets/js/main.js"></script>

    <!-- <script src="<?= $theme_path ?>/assets//js/jquery.dataTables.min.js"></script> -->
    <!-- <script src="<?= $theme_path ?>/assets//js/dataTables.buttons.min.js"></script> -->
    <!-- <script src="<?= $theme_path ?>/assets//js/buttons.html5.min.js"></script> -->
    <!-- <script src="<?= $theme_path ?>/assets/ajax/libs/jszip/3.10.1/jszip.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- datatable js -->

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>


    <script type="text/javascript">
        $('#table_id').DataTable({
            dom: 'Bfrtip',
            responsive: true,
            pageLength: 25,
            buttons: ['copy', 'csv', 'excel']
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
</body>

</html>