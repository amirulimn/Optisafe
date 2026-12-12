<?php
// 1. Session Safety Check
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. User Data Fallback
$user_name = isset($_SESSION['nama_pengguna']) ? $_SESSION['nama_pengguna'] : 'Guest';
$user_email = isset($_SESSION['emel_pengguna']) ? $_SESSION['emel_pengguna'] : '';
$user_id = isset($_SESSION['id_pengguna']) ? $_SESSION['id_pengguna'] : 0;

// 3. FETCH NOTIFICATIONS (This was missing)
// We need to check if $conn exists (it should come from the parent page), 
// but strictly to be safe we use the variable if the parent included config.
if(isset($conn) && $user_id != 0) {
    $notif_dropdown_query = "SELECT masa_dikesan, status_amaran FROM eventmicrosleep 
                             WHERE id_Pengguna = '$user_id' 
                             AND DATE(masa_dikesan) = CURDATE() 
                             ORDER BY masa_dikesan DESC LIMIT 3";
    $notif = mysqli_query($conn, $notif_dropdown_query);
} else {
    // Fallback if no connection or user
    $notif = false; 
}
?>

<?php
// Display Flash Messages (Success/Error alerts)
if(isset($message)){
   foreach($message as $msg){ 
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <div class="header-2">

      <div class="flex">

         <nav class="navbar">
               <a href="dashboard.php">Home</a>
               <a href="history.php">History</a>
               <a href="setting.php">Setting</a>
         </nav>

         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
         </div>

         <a href="dashboard.php" class="logo">OptiSafe.</a>

         <div class="icons">
            <div id="notification-btn" class="notification-box">
               <i class="fas fa-bell"></i>
               <span id="notif-badge" class="badge" style="display:none;">0</span>
            </div>
            
            <div id="user-btn" class="fas fa-user"></div>
         </div>

         <div class="user-box">
            <p>Username : <span><?php echo $user_name; ?></span></p>
            <p>Email : <span><?php echo $user_email; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
         </div>

         <div class="notification-dropdown">
            <h3>Recent Alerts</h3>
            <div class="notif-list">
               <?php 
               if($notif && mysqli_num_rows($notif) > 0){
                  while($row = mysqli_fetch_assoc($notif)){
                     $time = date("h:i A", strtotime($row['masa_dikesan']));
                     $status = strtoupper($row['status_amaran']);
                     
                     // Color logic: Drowsiness = Red, Yawning = Orange
                     $color = (stripos($status, 'DROWSINESS') !== false) ? '#e74c3c' : '#f39c12';
                     
                     echo "
                     <div class='notif-item'>
                        <span style='color:$color; font-weight:bold;'>$status</span>
                        <span class='time'>$time</span>
                     </div>
                     ";
                  }
               } else {
                  echo "<p class='empty-notif'>No alerts today.</p>";
               }
               ?>
            </div>
            <a href="history.php" class="btn" style="width:100%; margin-top:1rem; font-size:1.2rem; padding:0.8rem;">View All History</a>
         </div>

      </div>
   </div>

</header>