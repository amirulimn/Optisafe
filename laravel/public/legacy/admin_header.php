<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <div class="flex">

      <a href="admin_dashboard.php" class="logo">Admin<span>Optisafe</span></a>

      <nav class="navbar">
         <a href="admin_dashboard.php">Dashboard</a>
         
         <a href="admin_logs.php">Event Logs</a>
         
         <a href="admin_user.php">Manage Users</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="account-box">
         <p>Username : <span><?php echo $_SESSION['nama_admin']; ?></span></p>
         <p>Email : <span><?php echo $_SESSION['emel_admin']; ?> </span></p> 
         
         <a href="logout.php" class="delete-btn">logout</a>
      </div>

   </div>

</header>