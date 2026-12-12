<?php
// Prevent caching so data is always fresh
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Content-Type: application/json');

include('config/constant.php');

if(!isset($_SESSION['id_pengguna'])){
    echo json_encode(['error' => 'Not Logged In']);
    exit();
}

$user_id = $_SESSION['id_pengguna'];

// Get System Status
$status_query = "SELECT system_status FROM system_control WHERE control_id = 1";
$res = mysqli_query($conn, $status_query);
$row = mysqli_fetch_assoc($res);
$status = $row['system_status'] ?? 'OFFLINE';


// Current Alert (Green Donut) ---
// Drops by 20% for every event in the LAST 5 MINUTES.
$alert_query = "SELECT status_amaran FROM eventmicrosleep 
                WHERE id_Pengguna = '$user_id' 
                AND masa_dikesan >= NOW() - INTERVAL 5 MINUTE";

$alert_res = mysqli_query($conn, $alert_query);
$recent_events_count = mysqli_num_rows($alert_res);

// Calculate Alertness
$current_alertness = 100 - ($recent_events_count * 20);
if($current_alertness < 0) $current_alertness = 0;


//  Microsleep Risk (Red Donut) ---
// Looks at the LAST 5 MINUTES to determine fatigue.
// Yawns add 15% Risk. Microsleeps add 40% Risk.
$risk_query = "SELECT status_amaran FROM eventmicrosleep 
               WHERE id_Pengguna = '$user_id' 
               AND masa_dikesan >= NOW() - INTERVAL 5 MINUTE";

$risk_res = mysqli_query($conn, $risk_query);

$yawn_count = 0;
$micro_count = 0;

while($row = mysqli_fetch_assoc($risk_res)){
    if(stripos($row['status_amaran'], 'Yawning') !== false) {
        $yawn_count++;
    }
    if(stripos($row['status_amaran'], 'Drowsiness') !== false) {
        $micro_count++;
    }
}

// Calculate Risk
$risk_level = ($yawn_count * 15) + ($micro_count * 40);
if($risk_level > 100) $risk_level = 100;


// Notification Count
// total events for TODAY to show on the Red Badge
$notif_query = "SELECT COUNT(*) as total_today FROM eventmicrosleep 
                WHERE id_Pengguna = '$user_id' 
                AND DATE(masa_dikesan) = CURDATE()";
$notif_res = mysqli_query($conn, $notif_query);
$notif_data = mysqli_fetch_assoc($notif_res);
$today_count = $notif_data['total_today'];


// Get Time of Last Event
$time_query = "SELECT masa_dikesan FROM eventmicrosleep 
               WHERE id_Pengguna = '$user_id' 
               ORDER BY masa_dikesan DESC LIMIT 1";
$time_res = mysqli_query($conn, $time_query);
$last_time = (mysqli_num_rows($time_res) > 0) ? 
             date("H:i:s", strtotime(mysqli_fetch_assoc($time_res)['masa_dikesan'])) : 
             date("H:i:s");

// Send Data (notif icon)
echo json_encode([
    'status' => $status,
    'safety_score' => $current_alertness,
    'fatigue_level' => $risk_level,
    'time' => $last_time,
    'notif_count' => $today_count  // <--- The Bell reads this
]);
?>