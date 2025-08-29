<?php
// Example metric values from your PHP variables
$totalCities = (int) $cty[0]['ccount'];
$totalCenters = (int) $center[0]['centercount'];
$submittedCenters = (int) $submitted_centers[0]['totalregcount'];
$pendingCenters = (int) $reg;

// Data for bar and pie charts
$metricsData = [
  ["label" => "Total Cities", "y" => $totalCities],
  ["label" => "Total Centers", "y" => $totalCenters],
  ["label" => "Submitted Centers", "y" => $submittedCenters],
  ["label" => "Pending Centers", "y" => $pendingCenters]
];


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Dashboard with User-Friendly Charts</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <link rel="shortcut icon" type="image/x-icon" href="<?= $theme_path ?>/images/favicon.png">


  <style>
    .hover-shadow {
      transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .hover-shadow:hover {
      transform: translateY(-4px);
      box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
      /* Bootstrap shadow-lg style */
    }

    .chart-container {
      margin-top: 30px;
    }
  </style>
</head>

<body>
  <?php
  $submittedCenters = (int) $submitted_centers[0]['totalregcount'];
  $pendingCenters = (int) $reg;

  $dataPoints = [
    ["label" => "Submitted Centers", "y" => $submittedCenters],
    ["label" => "Pending Centers", "y" => $pendingCenters]
  ];
  ?>
  <div class="container mt-5">
    <h2 class="mb-4">Dashboard </h2>
    <div class="row mb-3">
      <!-- Total Cities -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 shadow-sm hover-shadow">
          <div class="card-body bg-light">
            <div class="row align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Cities</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  <?php echo (int) $cty[0]['ccount']; ?>
                </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-city fa-2x text-success"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Centers -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 shadow-sm hover-shadow">
          <div class="card-body bg-light">
            <div class="row align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Centers</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  <?php echo (int) $center[0]['centercount']; ?>
                </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-building fa-2x text-warning"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--- Submitted Centers  -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 shadow-sm hover-shadow">
          <div class="card-body bg-light">
            <div class="row align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Submitted Centers</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  <?php echo (int) $submitted_centers[0]['totalregcount']; ?>
                </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-check fa-2x text-warning"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Centers -->

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100 shadow-sm hover-shadow">
          <div class="card-body bg-light">
            <div class="row align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Pending Centers</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                  <?php echo (int) $reg; ?>

                </div>
              </div>
              <div class="col-auto">
                <!-- <i class="bi bi-file-earmark-spreadsheet-fill"></i> -->
                <a class="icon" href="<?php echo $this->config->item('base_url') ?>admin/pending_export"><i
                    class="bi bi-file-earmark-spreadsheet-fill"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>


    </div>


    <div class="row">

      <div class="card col-12 margin-left: 2px;">
        <div class="chart-container">
          <h5 class="p-2"></h5>
          <div id="pieChartContainer" style="height: 300px; width: 100%;"></div>
        </div>
      </div>

    </div>
  </div>

  <script>
    window.onload = function () {

      var pieChart = new CanvasJS.Chart("pieChartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: {
          text: "Submitted and Not Submitted Centers"
        },
        data: [{
          type: "pie",
          indexLabel: "{label}: {y}",
          toolTipContent: "<b>{label}</b>: {y} submissions (#percent%)",
          dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
        }]
      });
      pieChart.render();
    }

  </script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>