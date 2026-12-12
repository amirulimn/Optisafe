<?php
include('config/constant.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST['verify_email'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if email exists in PENGGUNA table
    $check_user = mysqli_query($conn, "SELECT * FROM `pengguna` WHERE emel = '$email'");

    if(mysqli_num_rows($check_user) > 0){
        // Email found! Save it in session and go to reset page
        $_SESSION['reset_email'] = $email;
        header('location:reset_password.php');
        exit();
    } else {
        $message[] = 'Email not found in system!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Verify Email | OptiSafe</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style1.css">
   <link rel="icon" href="images/icon.png" type="image/png">

</head>
<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>';
   }
}
?>

<div class="form-container">
   <form action="" method="post">
      <h3>Reset Password</h3>
      <p>Please enter your registered email address.</p>
      
      <input type="email" name="email" placeholder="Enter your Email" required class="box">
      
      <input type="submit" name="verify_email" value="Verify Email" class="btn">
      
      <p style="margin-top:5px; font-size: 1.8rem;">Already have an account? 
      <a href="login.php" style="color: #0000FF; font-size: 1.8rem;">Login Here</a>
    
      </p>
   </form>
</div>

</body>
</html>