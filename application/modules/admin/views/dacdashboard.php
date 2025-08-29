<?php
    $userdata = $this->session->userdata('logged_in');
     // echo "<pre>"; print_r($sumdata); exit;
    if(empty($userdata)) { redirect($this->config->item('base_url').'admin/index'); }
?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
        /* Set a fixed size for the chart container */
        #chart-container {
            width: 500px;
            height: 300px;
            margin: auto;
        }
    </style>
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
                                            <li><span class="bread-blod">Dashboard</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
      <div class="breadcome-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="breadcome-list">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-transform: uppercase;text-align: center;">
                                        <h2>C-CDAC Agniveer Vayu (STAR) Examination 2025</h2> 
                                        <h4>Exam Live Monitoring</h> 
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       <div class="analytics-sparkle-area">
            <div class="container-fluid">
                <div class="row">
                  
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="analytics-sparkle-line reso-mg-b-30 table-mg-t-pro dk-res-t-pro-30">
                            <div class="analytics-content">
                                <h2>Total Centers</h2>
                                <h2><span class="counter"><?php echo (int)$center[0]['centercount'];?></span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2>
                                <span class="text-default">100%</span>
                                <div class="progress m-b-0">
                                    <div class="progress-bar progress-bar-default" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:100%;"> <span class="sr-only">20% Complete</span> </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="analytics-sparkle-line reso-mg-b-30">
                            <div class="analytics-content">
                                <h2>Total Online Centers</h2>
                                <h2><span class="counter">148</span>  </h2>
                                <!-- <h2><span class="counter"><?php echo (int)$onoff[0]['online_count'];?></span>  </h2> -->
                                <span class="text-info">100%</span>
                                <div class="progress m-b-0">
                                    <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:100%;"> <span class="sr-only">100%</span> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="analytics-sparkle-line reso-mg-b-30">
                            <div class="analytics-content">
                                <h2>Total Offline Centers</h2>
                                <h2><span class="counter">0</span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2>
                                <!-- <h2><span class="counter"><?php echo (int)$onoff[0]['offline_count'];?></span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2> -->
                                <span class="text-inverse">0%</span>
                                <div class="progress m-b-0">
                                    <div class="progress-bar progress-bar-inverse" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:0%;"> <span class="sr-only">230% Complete</span> </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <br/>
                <div class="row">
                    
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="analytics-sparkle-line table-mg-t-pro dk-res-t-pro-30">
                            <div class="analytics-content">
                                <h2>Total Cameras Count</h2>
                                <h2><span class="counter">2471</span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2>
                                <!-- <h2><span class="counter"><?php echo (int)$onoff[0]['total_count'];?></span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2> -->
                                <span class="text-success">100%</span>
                                <div class="progress m-b-0">
                                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:100%;"> <span class="sr-only">230% Complete</span> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="analytics-sparkle-line reso-mg-b-30">
                            <div class="analytics-content">
                                <h2>Total States</h2>
                                <!--h2><span class="counter"><?php echo (int)$st[0]['scount'];?></span>  </h2-->
                                <h2><span class="counter">29</span>  </h2>
                                <span class="text-success">100%</span>
                                <div class="progress m-b-0">
                                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:100%;"> <span class="sr-only">100%</span> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="analytics-sparkle-line reso-mg-b-30">
                            <div class="analytics-content">
                                <h2>Total Cities</h2>
                                <h2><span class="counter">77</span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2>
                                <!-- <h2><span class="counter"><?php echo (int)$cty[0]['ccount'];?></span> <span class="tuition-fees"><i class="educate-icon educate-apps"></i></span></h2> -->
                                <span class="text-warning">100%</span>
                                <div class="progress m-b-0">
                                    <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:100%;"> <span class="sr-only">230% Complete</span> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                     
                </div>
                <br/>
         <div class="row">
            
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                 <div class="analytics-sparkle-line reso-mg-b-30">
                    <div class="analytics-content">
                              <div id="chart-container">
                              <canvas id="myPieChart"></canvas>
                             </div>
                     </div> 
                </div>
            </div>
            
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                 <div class="analytics-sparkle-line reso-mg-b-30">
                    <div class="analytics-content">
                              <div id="chart-container">
                              <canvas id="donutChart"></canvas>
                             </div>
                     </div> 
                </div>
            </div>
        </div>
        <br/> 
        <br/> 
  <script>
        var ctx = document.getElementById('myPieChart').getContext('2d');
 
        var data = {
            labels: ['Online', 'Offline', 'Total'],
            datasets: [{
                label: 'Cameras Details',
                data: [
                    <?= $totals->total_online ?>, 
                    <?= $totals->total_offline ?>, 
                    <?= $totals->total_count ?>
                ],
                backgroundColor: ['#64d14b', '#D80027', '#006DF0'],
                borderColor: ['#218838', '#c82333', '#0056b3'],
                borderWidth: 1,
                barThickness: 20,  // Reduce bar width
                maxBarThickness: 30
            }]
        };
      
        var myPieChart = new Chart(ctx, {
            type: 'bar',
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    x: {
                        barThickness: 20,  // Sets a fixed bar width
                        maxBarThickness: 30, // Limits the maximum thickness
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
         

// Prepare data from PHP
 

const labels = ['States', 'Cities', 'Centers'];
const counts = [
    '29',
    // <?= $cmcount['total_states'] ?>,
    '77',
    // <?= $cmcount['total_cities'] ?>,
    <?= $cmcount['total_centers'] ?>
];

// Pie chart configuration
const dtx = document.getElementById('donutChart').getContext('2d');

new Chart(dtx, {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: counts,
            backgroundColor: ['#4CAF50', '#FF9800', '#2196F3'],  // Colors for each section
            hoverBackgroundColor: ['#45a049', '#f57c00', '#1e88e5']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                enabled: true
            }
        }
    }
});

    </script>      