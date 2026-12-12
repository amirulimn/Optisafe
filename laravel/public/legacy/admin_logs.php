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
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin | Event Logs</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">
   <link rel="icon" href="images/icon.png" type="image/png">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="dashboard">

   <h1 class="title">Optisafe Logs</h1>

   <div style="text-align: right; max-width: 1200px; margin: 0 auto;">
       <button onclick="window.print()" class="print-btn"><i class="fas fa-print"></i> Print Logs</button>
   </div>

   <div class="table-box" style="margin: 0 auto; max-width: 1200px;">
       
       <table>
           <thead>
               <tr>
                   <th>ID</th>
                   <th>Date & Time</th>
                   <th>Driver Name</th>
                   <th>Alert Type</th>
                   <th>Values (EAR / MAR)</th>
               </tr>
           </thead>
           <tbody>
            <?php
            // 1. JOIN QUERY: Get Event Data + User Name
            $log_query = "SELECT e.*, p.nama, p.emel 
                        FROM eventmicrosleep e 
                        JOIN pengguna p ON e.id_Pengguna = p.id_Pengguna 
                        ORDER BY e.masa_dikesan DESC";
                        
            $log_res = mysqli_query($conn, $log_query);

            if(mysqli_num_rows($log_res) > 0){
                while($row = mysqli_fetch_assoc($log_res)){
                    
                    // --- BADGE LOGIC ---
                    // Check strictly for 'Drowsiness' or 'Microsleep' to be RED
                    // Everything else (like 'Yawning') becomes ORANGE
                    $status_text = $row['status_amaran'];
                    
                    if (stripos($status_text, 'Drowsiness') !== false || stripos($status_text, 'Microsleep') !== false) {
                        $badge_class = 'badge-danger'; // Red
                    } else {
                        $badge_class = 'badge-warning'; // Orange
                    }
                    
                    // Format Date & Time separately for cleaner look
                    $date_formatted = date("d M Y", strtotime($row['masa_dikesan']));
                    $time_formatted = date("h:i:s A", strtotime($row['masa_dikesan']));

                    echo "<tr>
                        <td><span style='color:var(--light-color);'>#{$row['id_Event']}</span></td>
                        
                        <td>
                            <div style='font-weight:600;'>{$date_formatted}</div>
                            <div style='color:var(--light-color); font-size:1.3rem;'>{$time_formatted}</div>
                        </td>
                        
                        <td style='text-transform: capitalize;'>
                            <b>{$row['nama']}</b><br>
                            <span style='font-size:1.3rem; color:var(--light-color);'>{$row['emel']}</span>
                        </td>
                        
                        <td style='text-align: center;'>
                            <span class='status-badge {$badge_class}'>{$status_text}</span>
                        </td>

                        <td>
                            <div style='background: #f9f9f9; padding: 0.5rem 1rem; border-radius: .5rem; display:inline-block; border:1px solid #eee; font-size:1.4rem;'>
                                EAR: <b>{$row['ear_val']}</b> &nbsp;|&nbsp; MAR: <b>{$row['mar_val']}</b>
                            </div>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='empty'>No events recorded in the system yet.</td></tr>";
            }
            ?>
        </tbody>
       </table>

   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>