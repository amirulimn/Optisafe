<?php
include('config/constant.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Security: If they didn't verify email, kick them back to login
if(!isset($_SESSION['reset_email'])){
    header('location:login.php');
    exit();
}

if(isset($_POST['update_password'])){
    
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
    $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
    $email = $_SESSION['reset_email'];

    if($pass != $cpass){
        $message[] = 'Confirm password does not match!';
    } else {
        // Update the password in the database
        $update = mysqli_query($conn, "UPDATE `pengguna` SET katalaluan = '$pass' WHERE emel = '$email'");
        
        if($update){
            // Success! Clear the session so they can't reset again without verifying
            unset($_SESSION['reset_email']);
            
            // Redirect to login with a javascript alert
            echo "<script>
                alert('Password updated successfully! Please login.');
                window.location.href='login.php';
            </script>";
        } else {
            $message[] = 'Failed to update password. Try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Reset Password | OptiSafe</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style1.css">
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
      <h3>Set New Password</h3>
      <p>Resetting password for: <br><b><?php echo $_SESSION['reset_email']; ?></b></p>
      
     <div class="password-wrapper">
          <input type="password" name="password" id="new_pass" placeholder="New Password" required class="box">
          <i class="fas fa-eye password-toggle" onclick="togglePass('new_pass', this)"></i>
      </div>

      <div class="password-wrapper">
          <input type="password" name="cpassword" id="confirm_pass" placeholder="Confirm New Password" required class="box">
          <i class="fas fa-eye password-toggle" onclick="togglePass('confirm_pass', this)"></i>
      </div>

      <input type="submit" name="update_password" value="Update Password" class="btn">
   </form>
</div>

<script src="js/script.js"></script>

</body>
</html>