<?php

include('config/constant.php'); 

if(isset($_POST['submit'])){

   $nama = mysqli_real_escape_string($conn, $_POST['nama']);
   $emel = mysqli_real_escape_string($conn, $_POST['emel']);
   
   // ENCRYPTION ENABLED: We use MD5 here
   $katalaluan = mysqli_real_escape_string($conn, md5($_POST['katalaluan']));
   $ckatalaluan = mysqli_real_escape_string($conn, md5($_POST['ckatalaluan'])); // Fixed typo: added 'l'

   // Check if EMAIL already exists
   $select_users = mysqli_query($conn, "SELECT * FROM `pengguna` WHERE emel = '$emel'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $message[] = 'User with this email already exists!';
   }else{
      // Compare the HASHED passwords
      if($katalaluan != $ckatalaluan){
         $message[] = 'Confirm password does not match!';
      }else{
         // Save the MD5 HASH to the database
         $insert_query = "INSERT INTO `pengguna`(nama, emel, katalaluan) VALUES('$nama', '$emel', '$katalaluan')";
         mysqli_query($conn, $insert_query) or die('Query failed');
         
         $message[] = 'Registered successfully!';
         header('location:login.php');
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
   <title>Register | Optisafe</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style1.css">

</head>
<body>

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

   
<div class="form-container">

   <form action="" method="post">

    <img src="images/optisafe.png" class="logo" alt="OptiSafe Logo">
      <p><a href="login.php">Login</a> | <a href="register.php">Register</a></p>

      <input type="text" name="nama" placeholder="enter your username" required class="box">
      <input type="email" name="emel" placeholder="enter your email" required class="box">
      
      <div class="password-wrapper">
          <input type="password" name="katalaluan" placeholder="enter your password" required class="box">
          <i class="fas fa-eye password-toggle"></i>
      </div>

      <div class="password-wrapper">
          <input type="password" name="ckatalaluan" placeholder="re-enter your password" required class="box">
          <i class="fas fa-eye password-toggle"></i>
      </div>
      <input type="submit" name="submit" value="register now" class="btn">
    
      <p style="margin-top:5px; font-size: 1.8rem;">Already have an account? 
      <a href="login.php" style="color: #0000FF; font-size: 1.8rem;">Login Here</a>
   
   </form>

</div>

<script src="js/script.js"></script>

</body>
</html>