<?php
include('config/constant.php');

//start session if it is NOT already running
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Security Check
if(!isset($_SESSION['id_pengguna'])){
   header('location:login.php');
   exit(); 
}

$user_id = $_SESSION['id_pengguna'];
$user_name = $_SESSION['nama_pengguna'];

// --- DATA FETCHING ---

// A. Check System Status
$status_query = "SELECT system_status FROM system_control WHERE control_id = 1";
$status_res = mysqli_query($conn, $status_query);
$sys_row = mysqli_fetch_assoc($status_res);
$current_status = $sys_row['system_status']; 


// --- B. CALCULATE SCORES ---

// 1. Current Alertness (Green Donut)
$alert_query = "SELECT status_amaran FROM eventmicrosleep 
                WHERE id_Pengguna = '$user_id' 
                AND masa_dikesan >= NOW() - INTERVAL 5 MINUTE";
$alert_res = mysqli_query($conn, $alert_query);
$recent_count = mysqli_num_rows($alert_res);

$safety_score = 100 - ($recent_count * 20);
if($safety_score < 0) $safety_score = 0;


// 2. Microsleep Risk (Red Donut)
$risk_query = "SELECT status_amaran FROM eventmicrosleep 
               WHERE id_Pengguna = '$user_id' 
               AND masa_dikesan >= NOW() - INTERVAL 5 MINUTE";
$risk_res = mysqli_query($conn, $risk_query);

$yawn_count = 0;
$micro_count = 0;

while($row = mysqli_fetch_assoc($risk_res)){
    if(stripos($row['status_amaran'], 'Yawning') !== false) $yawn_count++;
    if(stripos($row['status_amaran'], 'Drowsiness') !== false) $micro_count++;
}

$fatigue_level = ($yawn_count * 15) + ($micro_count * 40);
if($fatigue_level > 100) $fatigue_level = 100;


// C. Fetch Last 20 Readings (For Line Graphs)
$graph_query = "SELECT masa_dikesan, ear_val, mar_val 
                FROM eventmicrosleep 
                WHERE id_Pengguna = '$user_id' 
                ORDER BY masa_dikesan DESC LIMIT 20";
$graph_res = mysqli_query($conn, $graph_query);

$times = [];
$ear_data = [];
$mar_data = [];

while($row = mysqli_fetch_assoc($graph_res)){
    // Reverse array so graph flows left-to-right (Oldest -> Newest)
    array_unshift($times, date("H:i:s", strtotime($row['masa_dikesan'])));
    array_unshift($ear_data, $row['ear_val']);
    array_unshift($mar_data, $row['mar_val']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard | OptiSafe</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style1.css">
   <link rel="icon" href="images/icon.png" type="image/png">


   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
   
<?php include 'header.php'; ?>

<div class="dashboard-container">

   <section class="dashboard-card">
            <h1 class="date-time"></h1>
            <p class="greeting">Hi, <span><?php echo $_SESSION['nama_pengguna']; ?></span> !</p>
            
            <p class="status-line">IoT Status : 
                <span id="iot-status" class="status-connected">
                    <?php echo ($current_status == 'READY' || $current_status == 'ACTIVE') ? 'Connected' : 'Disconnected'; ?>
                </span>
            </p>
            <p class="status-line">Condition : <span class="status-good">Good</span></p>
   </section>

   <section class="ratio-section">
            
        <div class="ratio-item">
            <p class="ratio-title">Current Alertness</p>
            <div id="safety-donut" class="donut-chart" style="--ratio: <?php echo $safety_score; ?>; --color: var(--ratio-green);">
               <div id="safety-text" class="ratio-percent"><?php echo $safety_score; ?>%</div>
            </div>
        </div>

        <div class="ratio-item">
            <p class="ratio-title">Microsleep Risk</p>
            <div id="fatigue-donut" class="donut-chart" style="--ratio: <?php echo $fatigue_level; ?>; --color: var(--ratio-yellow);">
               <div id="fatigue-text" class="ratio-percent"><?php echo $fatigue_level; ?>%</div>
            </div>
        </div>
   </section>

    <section class="chart-section">
        <div class="chart-card">
            <div class="chart-header">
                <p class="chart-title">Eye Aspect Ratio (EAR)</p>
            </div>
            
            <div class="chart-scroll-wrapper">
                <div class="chart-box-inner">
                    <canvas id="eyeChart"></canvas>
                </div>
            </div>
            <div class="time-filter">
                <button class="filter-btn live">Live</button>
                <button class="filter-btn">1H</button>
            </div>
        </div>
    </section>

    <section class="chart-section">
        <div class="chart-card">
            <div class="chart-header">
                <p class="chart-title">Mouth Aspect Ratio (MAR)</p>
            </div>

            <div class="chart-scroll-wrapper">
                <div class="chart-box-inner">
                    <canvas id="mouthChart"></canvas>
                </div>
            </div>
            <div class="time-filter">
                <button class="filter-btn live">Live</button>
                <button class="filter-btn">1H</button>
            </div>
        </div>
    </section>

</div>

<script>
    // Pass PHP Data to JavaScript for the Line Charts
    const chartData = {
        times: <?php echo json_encode($times); ?>,
        ear: <?php echo json_encode($ear_data); ?>,
        mar: <?php echo json_encode($mar_data); ?>
    };
</script>

<script src="js/script.js"></script>
</body>
</html>