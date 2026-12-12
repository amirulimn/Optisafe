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


// Active Driver 
$active_driver_name = "None";
$iot_status = "OFFLINE";

if($conn){
    $sys_query = mysqli_query($conn, "SELECT sc.system_status, p.nama 
                                      FROM system_control sc 
                                      LEFT JOIN pengguna p ON sc.active_driver_id = p.id_Pengguna 
                                      WHERE sc.control_id = 1");
    if(mysqli_num_rows($sys_query) > 0){
        $sys_row = mysqli_fetch_assoc($sys_query);
        $iot_status = $sys_row['system_status'];
        if($iot_status == 'READY' || $iot_status == 'ACTIVE'){
            $active_driver_name = $sys_row['nama'];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">
    <link rel="icon" href="images/icon.png" type="image/png">


</head>
<body>
    
<?php include 'admin_header.php'; ?>

<section class="dashboard">

    <h1 class="title">Admin Dashboard</h1>

    <div class="box-container">

        <div class="box">
            <?php
                $select_events = mysqli_query($conn, "SELECT COUNT(id_Event) AS total_events FROM `eventmicrosleep`");
                $fetch_events = mysqli_fetch_assoc($select_events);
                $total_microsleeps = $fetch_events['total_events'] ?? 0;
            ?>
            <h3><?php echo $total_microsleeps; ?></h3>
            <p>Total Drowsiness Events</p>
        </div>

        <div class="box">
            <?php 
                $select_account = mysqli_query($conn, "SELECT COUNT(id_Pengguna) AS total_accounts FROM `pengguna`");
                $fetch_account = mysqli_fetch_assoc($select_account);
                $number_of_account = $fetch_account['total_accounts'] ?? 0;
            ?>
            <h3><?php echo $number_of_account; ?></h3>
            <p>Registered Drivers</p>
        </div>

        <div class="box">
            <?php 
                if($iot_status == 'READY' || $iot_status == 'ACTIVE') {
                    echo '<h3 style="color:#2ecc71">ONLINE</h3>';
                } else {
                    echo '<h3 style="color:#e74c3c">OFFLINE</h3>';
                }
            ?>
            <p>Current Driver: <span><?php echo $active_driver_name; ?></span></p>
        </div>

    </div>

    <div class="dashboard-table-container">

        <div class="table-box">
            <h3><i class="fas fa-exclamation-triangle" style="color:var(--red);"></i> Recent Alerts</h3>
            <table>
                <thead>
                    <tr>
                        <th>Driver</th>
                        <th>Time</th>
                        <th style="text-align:center;">Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Join table to get User Name instead of ID
                    $log_query = "SELECT p.nama, e.masa_dikesan, e.status_amaran 
                                  FROM eventmicrosleep e 
                                  JOIN pengguna p ON e.id_Pengguna = p.id_Pengguna 
                                  ORDER BY e.masa_dikesan DESC LIMIT 5";
                    $log_res = mysqli_query($conn, $log_query);

                    if(mysqli_num_rows($log_res) > 0){
                        while($row = mysqli_fetch_assoc($log_res)){
                            
                            // --- UPDATED BADGE LOGIC ---
                            // Strict check for Drowsiness/Microsleep = RED
                            // Yawning = ORANGE
                            $status_text = $row['status_amaran'];
                            
                            if (stripos($status_text, 'Drowsiness') !== false || stripos($status_text, 'Microsleep') !== false) {
                                $badge_class = 'badge-danger'; 
                            } else {
                                $badge_class = 'badge-warning';
                            }
                            
                            // Better date formatting (e.g. 10:30 PM)
                            $time_display = date('h:i A', strtotime($row['masa_dikesan']));
                            
                            echo "<tr>
                                <td style='text-transform: capitalize;'>{$row['nama']}</td>
                                <td>{$time_display}</td>
                                <td style='text-align:center;'>
                                    <span class='status-badge $badge_class'>{$status_text}</span>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='empty'>No recent alerts.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="table-box">
            <h3><i class="fas fa-user-injured" style="color:var(--orange);"></i> High Risk Drivers</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Total Events</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Count events per user to find the "tiredest" driver
                    $risk_query = "SELECT p.nama, COUNT(e.id_Event) as event_count 
                                   FROM eventmicrosleep e 
                                   JOIN pengguna p ON e.id_Pengguna = p.id_Pengguna 
                                   GROUP BY e.id_Pengguna 
                                   ORDER BY event_count DESC LIMIT 5";
                    $risk_res = mysqli_query($conn, $risk_query);

                    if(mysqli_num_rows($risk_res) > 0){
                        while($row = mysqli_fetch_assoc($risk_res)){
                            echo "<tr>
                                <td style='text-transform: capitalize;'>{$row['nama']}</td>
                                <td style='font-weight:bold; color:var(--red); font-size:1.8rem;'>{$row['event_count']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' class='empty'>No data yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>