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

// --- DELETE USER LOGIC ---
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    
    if ($conn) {
        // 1. First delete their history/logs to avoid "Foreign Key" errors (Good Practice)
        mysqli_query($conn, "DELETE FROM `eventmicrosleep` WHERE id_Pengguna = '$delete_id'");

        // 2. Then delete the user account
        mysqli_query($conn, "DELETE FROM `pengguna` WHERE id_Pengguna = '$delete_id'") or die('query failed: ' . mysqli_error($conn));
    }
    
    header('location:admin_user.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Manage Users</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">
    <link rel="icon" href="images/icon.png" type="image/png">

</head>
<body>
    
<?php include 'admin_header.php'; ?>

<section class="users">

    <h1 class="title"> User Accounts </h1>

    <div class="box-container">
       <?php
          $select_users = mysqli_query($conn, "SELECT * FROM `pengguna`") or die('query failed');
          if(mysqli_num_rows($select_users) > 0){
              while($fetch_users = mysqli_fetch_assoc($select_users)){
       ?>
        <div class="box">
             <p> User ID : <span><?php echo $fetch_users['id_Pengguna']; ?></span> </p>
             <p> Username : <span><?php echo $fetch_users['nama']; ?></span> </p>
             <p> Email : <span><?php echo $fetch_users['emel']; ?></span> </p>
             
             <div style="display: flex; justify-content: center; gap: 1rem; margin-top: 1rem;">
                 
                 <a href="admin_user_activity.php?id=<?php echo $fetch_users['id_Pengguna']; ?>" class="option-btn" style="margin-top: 0; flex: 1;">
                     <i class="fas fa-chart-line"></i> View Activity
                 </a>

                 <button type="button" 
                         onclick="openDeleteModal('<?php echo $fetch_users['id_Pengguna']; ?>', '<?php echo $fetch_users['nama']; ?>')" 
                         class="delete-btn" 
                         style="margin-top: 0; flex: 1; border:none;">
                     <i class="fas fa-trash"></i> Delete User
                 </button>

             </div>
        </div>
       <?php
              }
          } else {
              echo '<p class="empty">No users added yet!</p>';
          }
       ?>
    </div>

</section>

<div id="deleteModal" class="modal">
    <div class="modal-content">
        <br>
        <i class="fas fa-exclamation-triangle" style="font-size: 5rem; color: #c0392b; margin-bottom: 1.5rem;"></i>
        <h2>Delete User?</h2>
        <p>
            Are you sure you want to delete <b id="deleteUserName">this user</b>?<br>
            This will also delete all their detection history.
        </p>
        
        <div class="modal-btns">
            <button onclick="closeDeleteModal()" class="modal-btn-cancel">Cancel</button>
            
            <a href="#" id="confirmDeleteLink" class="modal-btn-delete">Yes, Delete</a>
        </div>
    </div>
</div>
<script src="js/admin_script.js"></script>

</body>
</html>