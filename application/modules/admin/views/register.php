<!doctype html>
<html class="no-js" lang="">

<head>
  <?php $theme_path = $this->config->item('theme_locations') . $this->config->item('active_template'); ?>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>I-NET | TET Exam - 2024</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- favicon
        ============================================ -->
  <!-- <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico"> -->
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
</head>

<body>
  <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->

  <div class="error-pagewrap">
    <div class="error-page-int">
      <!-- <div class="text-center custom-login">
                <h3>Registration</h3>
                <p>This is the best app ever!</p>
            </div> -->
      <div class="content-error">
        <div class="hpanel">
          <div class="panel-body">
            <div class="row">
              <div class="m-b-md custom-login">
                <h3>
                  <div class=" col-lg-12 text-center p-3">
                    <img src="<?php echo $this->config->item('base_url'); ?>images/inet_logo.png" alt="CDAC-2025"
                      width="100" height="70">
                  </div>
                  <hr />
                </h3>
              </div>

              <h3 class="col-lg-12 text-center" style="margin-top: 5px;">Haryana TET Exam<h3>

            </div>
            <hr />
            <form class="loginForm" id="loginForm"
              action="<?php echo $this->config->item('base_url') ?>admin/add_reg_data" method="post" autocomplete="off"
              enctype="multipart/form-data">

              <?php
              if ($this->session->flashdata('true')) {
                ?>
                <div class="alert alert-success">
                  <?php echo $this->session->flashdata('true'); ?>
                </div>
                <?php
              } else if ($this->session->flashdata('err')) {
                ?>
                  <div class="alert alert-danger">
                  <?php echo $this->session->flashdata('err'); ?>
                  </div>
              <?php } ?>



              <div class="form-group col-lg-12">
                <label for="exampledate" style="font-weight: 600; color: #333;">Date <span
                    style="color:#F00;">*</span></label>
                <input type="date" id="exampledate" name="exampledate" class="form-control" required>
                <span id="exampledate_err"
                  style="color:#F00; font-family: system-ui; font-size: 12px; margin-top: 5px;"></span>
              </div>


              <div class="form-group col-lg-12">
                <label>Session <span style="color:#F00;">*</span></label>
                <div class="d-flex">
                  <div class="form-check col-lg-4" id="session1_div">
                    <input class="form-check-input" type="radio" name="work_session" id="session1" value="1" required>
                    <label class="form-check-label" for="session1">Session - 1</label>
                  </div>
                  <div class="form-check col-lg-4" id="session2_div">
                    <input class="form-check-input" type="radio" name="work_session" id="session2" value="2" required>
                    <label class="form-check-label" for="session2">Session - 2</label>
                  </div>
                </div>
              </div>

              <div class="form-group col-lg-6">
                <label>State Name<span style="color:#F00;">*</span></label>
                <input type="text" class="form-control" id="state_name" name="state_name" value="Haryana" readonly
                  required>
                <span id="examplestatename" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
              </div>


              <div class="form-group col-lg-6">
                <label for="select2Single">Select City<span style="color:#F00;">*</span></label>
                <select class="form-control" name="CCcity" id="CCcity" required>
                  <option value="" selected disabled>Select City</option>
                  <?php if (!empty($city)) {
                    foreach ($city as $ct) { ?>
                      <option value="<?= $ct['cid'] ?>"><?= $ct['c_name'] ?></option>
                    <?php }
                  } ?>
                </select>
                <span id="CCcity_err" style="color:#F00; font-size: 12px;"></span>
              </div>


              <div class="form-group col-lg-12">
                <label for="select2Single">Select Center Name<span style="color:#F00;">*</span></label>
                <select class="form-control" name="CCcenter" id="CCcenter" required>
                  <option value="" selected disabled>Select Center</option>
                </select>
                <span id="CCcenter_err" style="color:#F00; font-size: 12px;"></span>
              </div>

              <div class="form-group col-lg-6">
                <label>Name<span style="color:#F00;">*</span></label>
                <input type="text" class="form-control" id="exampleInputName" name="exampleInputName"
                  placeholder="Enter Name" required>
                <span id="exampleInputName_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
              </div>
              <div class="form-group col-lg-6">
                <label>Mobile Number<span style="color:#F00;">*</span></label>
                <input type="text" class="form-control" id="exampleInputNumber" name="exampleInputNumber"
                  placeholder="Enter Mobile Number" maxlength="10" required>
                <span id="exampleInputNumber_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
              </div>


              <div class="form-group col-lg-12">
                <label>Upload<span style="color:#F00;">*</span></label>
                <input type="file" class="form-control" id="exampleInputPhoto" name="exampleInputPhoto" required>
                <span id="exampleInputPhoto_err" style="color:#F00; font-family: system-ui;font-size: 12px;"></span>
              </div>

              <div class="form-group col-lg-12 text-center">
                <button type="submit" class="btn btn-success btn-block loginbtn">Register</button>
                <button type="reset" class="btn btn-secondary btn-block loginbtn">Cancel</button>
              </div>
              <br />
              <div class="text-center login-footer">
                <span>Powered By I-Net Secure Labs Pvt. Ltd</span>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- jquery
        ============================================ -->
  <script src="<?= $theme_path ?>/assets/js/vendor/jquery-1.12.4.min.js"></script>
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

  <script type="text/javascript">
    var BASE_URL = '<?php echo $this->config->item('base_url'); ?>';
    $('#CCstate').on('change', function () {
      var CCstate = $("#CCstate").val();
      // alert(CCstate);
      $.ajax({
        url: BASE_URL + "admin/get_cities",
        type: 'POST',
        data: { CCstate: CCstate },
        success: function (result) {
          // alert(result);
          if (CCstate >= 1) {

            $("#CCcity").html(result);


          }

        }
      });

    });


    $('#CCcity').on('change', function () {


      var CCcity = $("#CCcity").val();
      //alert(CCcity);
      $.ajax({
        url: BASE_URL + "admin/get_center_data",
        type: 'POST',
        data: { CCcity: CCcity },
        success: function (result) {
          // alert(result);
          if (CCcity != "") {

            $("#CCcenter").html(result);


          }

        }
      });
    });

    $('#CCcenter').on('change', function () {
      var CCcenter = $("#CCcenter").val();
      // alert(CCcity);
      if (CCcenter == "0") {


        $("#user_det").hide();


      } else {

        var CCcenter = $("#CCcenter").val();
        //alert(CCcity);
        $.ajax({
          url: BASE_URL + "admin/check_center_data",
          type: 'POST',
          data: { CCcenter: CCcenter },
          success: function (result) {
            // alert(result);
            if (result >= 1) {

              $("#CCcenter_err").html("Data Already Submitted for this Center..!");

            } else {

              $("#user_det").show();
              $("#CCcenter_err").html("");
            }

          }
        });

      }
    });

    function registervalidate() {

      var i = 0;
      var CCstate = $("#CCstate").val();
      // alert(CCstate); 
      if (CCstate == 0) {
        $("#CCstate_err").html("Select State.");
        i = 1;
      }
      else {
        $("#CCstate_err").html("");
      }

      var CCcity = $("#CCcity").val();
      // alert(CCstate); 
      if (CCcity == 0) {
        $("#CCcity_err").html("Select City.");
        i = 1;
      }
      else {
        $("#CCcity_err").html("");
      }
      var CCcenter = $("#CCcenter").val();
      // alert(CCstate); 
      if (CCcenter == 0) {
        $("#CCcenter_err").html("Select Center.");
        i = 1;
      }
      else {
        $("#CCcenter_err").html("");
      }


      var exampleInputName = $("#exampleInputName").val();
      //alert(exampleInputName);
      var ffilter = /^[a-zA-Z.\s]{3,30}$/;
      if (exampleInputName == "" || exampleInputName == null || exampleInputName.trim().length == 0) {
        $("#exampleInputName_err").html("Enter Name");
        i = 1;
      }
      else if (!ffilter.test(exampleInputName)) {
        $("#exampleInputName_err").html("Alphabets and Min 3 to Max 30 ");
        i = 1;
      }
      else {
        $("#exampleInputName_err").html("");
      } //Referred Name


      var exampleInputNumber = $("#exampleInputNumber").val();
      //alert(ename);
      var mobfilter = /^[0-9]{10}$/;
      if (exampleInputNumber == "") {
        $("#exampleInputNumber_err").html("Enter Mobile Number");
        i = 1;
      }
      else if (!mobfilter.test(exampleInputNumber)) {
        $("#exampleInputNumber_err").html("Number and Min 10");
        i = 1;
      }
      else {
        $("#exampleInputNumber_err").html("");
      }


      if (i == 1) {
        return false;
      }
      else {
        // for_loading('Loading Data Please Wait...');
        // for_response('Data Added Successfully...');
        return true;
      }


    }


    $('#CCcity').on('change', function () {
      var CCcity = $(this).val();

      if (CCcity !== "") {
        $.ajax({
          url: BASE_URL + "admin/get_center_data",
          type: 'POST',
          data: { CCcity: CCcity },
          success: function (result) {
            $("#CCcenter").html(result);
          }
        });
      }
    });

  </script>
  <script>
    document.getElementById('exampledate').addEventListener('change', function () {
      const selectedDate = this.value;
      const session1 = document.getElementById('session1_div');
      const session2 = document.getElementById('session2_div');

      if (selectedDate === '2025-07-30') {
        session1.style.display = 'block';
        session2.style.display = 'none';
      } else if (selectedDate === '2025-07-31') {
        session1.style.display = 'block';
        session2.style.display = 'block';
      } else {
        session1.style.display = 'none';
        session2.style.display = 'none';
      }
    });

    // Fire once on page load
    window.addEventListener('load', () => {
      document.getElementById('exampledate').dispatchEvent(new Event('change'));
    });


    // validation for city and center
    document.addEventListener("DOMContentLoaded", function () {
      const form = document.querySelector("form");
      const city = document.getElementById("CCcity");
      const center = document.getElementById("CCcenter");

      form.addEventListener("submit", function (e) {
        let valid = true;

        // Clear old errors
        document.getElementById("CCcity_err").textContent = "";
        document.getElementById("CCcenter_err").textContent = "";

        // City validation (still allow only non-empty and not "0")
        if (city.value.trim() === "" || city.value === "0") {
          document.getElementById("CCcity_err").textContent = "Please select a city.";
          valid = false;
        }

        // Center validation (non-empty and not "0")
        if (center.value.trim() === "" || center.value === "0") {
          document.getElementById("CCcenter_err").textContent = "Please select a center.";
          valid = false;
        }

        if (!valid) {
          e.preventDefault(); // Stop form submission
        }
      });
    });


  </script>

</body>

</html>