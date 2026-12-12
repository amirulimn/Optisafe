<?php
include('config/constant.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_Admin = $_SESSION['id_Admin'];

if(!isset($id_Admin)){
   header('location:login.php');
   exit(); 
}

// 1. Check if ID is passed
if(isset($_GET['id'])){
    $user_id = $_GET['id'];
    
    // Fetch User Details
    $user_query = mysqli_query($conn, "SELECT * FROM `pengguna` WHERE id_Pengguna = '$user_id'");
    if(mysqli_num_rows($user_query) > 0){
        $user_row = mysqli_fetch_assoc($user_query);
        $user_name = $user_row['nama'];
    } else {
        header('location:admin_user.php'); // Invalid ID
        exit();
    }

    // 2. Fetch EAR/MAR Data for Charts (Last 20 Readings)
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

    // 3. Calculate Risk Score (Total Events)
    $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM eventmicrosleep WHERE id_Pengguna = '$user_id'");
    $count_res = mysqli_fetch_assoc($count_query);
    $total_events = $count_res['total'];

    // 4. NEW: Fetch Detailed History Table (Last 10 Events)
    $history_query = "SELECT masa_dikesan, status_amaran, ear_val, mar_val 
                      FROM eventmicrosleep 
                      WHERE id_Pengguna = '$user_id' 
                      ORDER BY masa_dikesan DESC LIMIT 10";
    $history_res = mysqli_query($conn, $history_query);

} else {
    header('location:admin_user.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin | User Activity </title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">
   <link rel="icon" href="images/icon.png" type="image/png">

   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>
   
<?php include 'admin_header.php'; ?>

<section class="dashboard">

    <a href="admin_user.php" class="option-btn back-btn"><i class="fas fa-arrow-left"></i> Back to Users</a>

    <div class="profile-header">
        <h3>Monitoring: <span style="color:var(--purple);"><?php echo $user_name; ?></span></h3>
        <p>User ID: <?php echo $user_id; ?> | Total Microsleep Events: <b style="color:var(--red);"><?php echo $total_events; ?></b></p>
    </div>

    <div class="charts-row">
        
        <div class="chart-container">
            <h3>Eye Aspect Ratio (EAR)</h3>
            <canvas id="earChart"></canvas>
        </div>

        <div class="chart-container">
            <h3>Mouth Aspect Ratio (MAR)</h3>
            <canvas id="marChart"></canvas>
        </div>

    </div>
    
    <div class="table-box" style="margin: 0 auto; max-width: 1200px;">
        <h3><i class="fas fa-history" style="color:var(--orange);"></i> Recent Event History</h3>
        
        <table>
            <thead>
                <tr>
                    <th>Time</th>
                    <th style="text-align: center;">Alert Type</th>
                    <th>EAR Value</th>
                    <th>MAR Value</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($history_res) > 0){
                    while($h_row = mysqli_fetch_assoc($history_res)){
                        
                        // --- UPDATED BADGE LOGIC ---
                        // Strict check for Drowsiness/Microsleep = RED
                        // Yawning = ORANGE
                        $status_text = $h_row['status_amaran'];
                        
                        if (stripos($status_text, 'Drowsiness') !== false || stripos($status_text, 'Microsleep') !== false) {
                            $alert_color = 'badge-danger'; 
                        } else {
                            $alert_color = 'badge-warning';
                        }
                        
                        // Clean Date Formatting
                        $date_display = date("d M Y, h:i A", strtotime($h_row['masa_dikesan']));
                        
                        echo "<tr>
                            <td>{$date_display}</td>
                            <td style='text-align: center;'>
                                <span class='status-badge $alert_color'>{$status_text}</span>
                            </td>
                            <td>{$h_row['ear_val']}</td>
                            <td>{$h_row['mar_val']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding:2rem;'>No events recorded yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
</section>

<script>
    // 1. Receive Data from PHP
    const times = <?php echo json_encode($times); ?>;
    const earData = <?php echo json_encode($ear_data); ?>;
    const marData = <?php echo json_encode($mar_data); ?>;

    // 2. EAR Chart Config (Green)
    new Chart(document.getElementById('earChart'), {
        type: 'line',
        data: {
            labels: times,
            datasets: [{
                label: 'EAR (Eye Closure)',
                data: earData,
                borderColor: '#00a50e',
                backgroundColor: 'rgba(0, 165, 14, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: false, title: {display: true, text: 'Ratio Value'} }
            }
        }
    });

    // 3. MAR Chart Config (Orange)
    new Chart(document.getElementById('marChart'), {
        type: 'line',
        data: {
            labels: times,
            datasets: [{
                label: 'MAR (Yawning)',
                data: marData,
                borderColor: '#f39c12',
                backgroundColor: 'rgba(243, 156, 18, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: false, title: {display: true, text: 'Ratio Value'} }
            }
        }
    });
</script>

<script src="js/admin_script.js"></script>

</body>
</html>