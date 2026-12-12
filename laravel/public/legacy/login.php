<?php 
include('config/constant.php'); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST['submit'])){

    $email = mysqli_real_escape_string($conn, $_POST['login_input']);
    $password = mysqli_real_escape_string($conn, md5($_POST['katalaluan'])); 

    // Check ADMIN Table First 
    $check_admin = mysqli_query($conn, "SELECT * FROM `admin` WHERE emel_admin = '$email' AND katalaluan_admin = '$password'");
    
    if(mysqli_num_rows($check_admin) > 0){
        $row = mysqli_fetch_assoc($check_admin);
        
        $_SESSION['nama_admin'] = $row['nama_admin']; 
        $_SESSION['emel_admin'] = $row['emel_admin']; 
        $_SESSION['id_Admin'] = $row['id_Admin'];
        $_SESSION['user_type'] = 'admin'; 
        
        header('location:admin_dashboard.php'); 
        exit();
    }

    // Check PENGGUNA Table Second 
    $check_user = mysqli_query($conn, "SELECT * FROM `pengguna` WHERE emel = '$email' AND katalaluan = '$password'");

    if(mysqli_num_rows($check_user) > 0){
        $row = mysqli_fetch_assoc($check_user);

        $_SESSION['nama_pengguna'] = $row['nama'];
        $_SESSION['emel_pengguna'] = $row['emel'];
        $_SESSION['id_pengguna'] = $row['id_Pengguna'];
        $_SESSION['user_type'] = 'user';

        // --- IOT BRIDGE ---
        $driver_id = $row['id_Pengguna'];
        $update_iot = "UPDATE system_control SET active_driver_id = '$driver_id', system_status = 'READY' WHERE control_id = 1";
        mysqli_query($conn, $update_iot);
        // ------------------

        header('location:dashboard.php'); 
        exit();

    } else {
        $message[] = 'Incorrect Email or Password!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login | Optisafe</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style1.css">
   <link rel="icon" href="images/icon.png" type="image/png">
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
       
      </div>
      ';
   }
}
?>

<div class="form-container">

   <form action="" method="post">
      <img src="images/optisafe.png" class="logo" alt="OptiSafe Logo">

      <p><a href="login.php">Login</a> | <a href="register.php">Register</a></p>
      
      <input type="email" name="login_input" placeholder="Enter your Email" required class="box">
      
      <div class="password-wrapper">
         <input type="password" name="katalaluan" id="id_password" placeholder="Enter your password" required class="box">
         <i class="fas fa-eye password-toggle" id="togglePassword"></i>
      </div>
      
      <p style="text-align: left;">
          <a href="forgot_password.php" style="color: #FF0000; font-size: 1.4rem;">Forgot Password?</a>
      </p>

      <input type="submit" name="submit" value="Login" class="btn">

   </form>

</div>

<script src="js/script.js"></script>

</body>
</html>