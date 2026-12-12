<?php
include('config/constant.php');


//start session if it is NOT already running
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if(!isset($_SESSION['id_pengguna'])){
   header('location:login.php');
   exit();
}

$user_id = $_SESSION['id_pengguna'];
$message = [];

// Threshold Settings
if(isset($_POST['update_thresholds'])){
    $new_ear = floatval($_POST['ear_value']);
    $new_mar = floatval($_POST['mar_value']);

    if($new_ear < 0.1 || $new_ear > 0.5) {
        $message[] = "EAR must be between 0.1 and 0.5";
    } elseif($new_mar < 0.3 || $new_mar > 2.0) {
        $message[] = "MAR must be between 0.3 and 2.0";
    } else {
        $update_query = "UPDATE system_control SET ear_threshold = '$new_ear', mar_threshold = '$new_mar' WHERE control_id = 1";
        if(mysqli_query($conn, $update_query)){
            $message[] = "Sensitivity settings updated!";
        } else {
            $message[] = "Failed to update settings.";
        }
    }
}

// Password Change
if(isset($_POST['update_password'])){
    $old_pass = mysqli_real_escape_string($conn, md5($_POST['old_pass']));
    $new_pass = mysqli_real_escape_string($conn, md5($_POST['new_pass']));
    $confirm_pass = mysqli_real_escape_string($conn, md5($_POST['confirm_pass']));

    $check_pass = mysqli_query($conn, "SELECT katalaluan FROM pengguna WHERE id_Pengguna = '$user_id' AND katalaluan = '$old_pass'");

    if(mysqli_num_rows($check_pass) > 0){
        if($new_pass == $confirm_pass){
            mysqli_query($conn, "UPDATE pengguna SET katalaluan = '$new_pass' WHERE id_Pengguna = '$user_id'");
            $message[] = 'Password updated successfully!';
        } else {
            $message[] = 'New passwords do not match!';
        }
    } else {
        $message[] = 'Old password incorrect!';
    }
}

// Reset Function (Triggered from Modal)
if(isset($_POST['clear_history'])){
    $delete_query = "DELETE FROM eventmicrosleep WHERE id_Pengguna = '$user_id'";
    if(mysqli_query($conn, $delete_query)){
        $message[] = 'History and Charts cleared!';
    } else {
        $message[] = 'Failed to clear history.';
    }
}

// Fetch current value
$data_query = "SELECT ear_threshold, mar_threshold FROM system_control WHERE control_id = 1";
$res = mysqli_query($conn, $data_query);
$row = mysqli_fetch_assoc($res);

$current_ear = $row['ear_threshold'] ?? 0.26;
$current_mar = $row['mar_threshold'] ?? 0.70;
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Setting | Optisafe</title>
   
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style1.css">
   <link rel="icon" href="images/icon.png" type="image/png">

   <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils/control_utils.js" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js" crossorigin="anonymous"></script>
</head>

<body>

<?php include 'header.php'; ?>

<div class="setting-container">
    
    <div class="settings-header">
        <h2 class="page-title" style="margin: 0; border: none;">Settings</h2>
    </div>

    <div class="setting-grid">

        <div class="setting-card">
            <h3><i class="fas fa-sliders-h"></i> Detection Sensitivity</h3>
            <p>Adjust thresholds manually or use the camera to calibrate.</p>
            
            <button type="button" class="btn" style="background-color: #333; margin-bottom: 20px;" onclick="startCalibration()">
                <i class="fas fa-camera"></i> Auto-Calibrate via Camera
            </button>

            <form action="" method="post">
                
                <style>
                    input[type=number]::-webkit-inner-spin-button, 
                    input[type=number]::-webkit-outer-spin-button { 
                        opacity: 1;
                        filter: invert(1); 
                        cursor: pointer;
                        height: 30px;      
                    }
                </style>
                            
                <div>
                <label>
                    Eye Threshold (EAR) 
                    <i class="fas fa-info-circle info-icon" onclick="openInfo('ear')" title="Click for info"></i>
                </label>
                <input type="number" step="0.01" min="0.1" max="0.5" id="input_ear" name="ear_value" 
                           value="<?php echo $current_ear; ?>" class="box" required>
                <small>Default EAR Value</small>
                </div>

                <div>
                    <label>
                        Mouth Threshold (MAR)
                        <i class="fas fa-info-circle info-icon" onclick="openInfo('mar')" title="Click for info"></i>
                    </label>
                    <input type="number" step="0.01" min="0.3" max="2.0" id="input_mar" name="mar_value" 
                           value="<?php echo $current_mar; ?>" class="box" required>
                    <small>Default MAR Value</small>
                </div>

                <button type="submit" name="update_thresholds" class="btn">Save Changes</button>
            </form>
        </div>

        <div class="setting-card">
            <h3><i class="fas fa-lock"></i> Change Password</h3>
            <p>Update your account security credentials.</p>
            <form action="" method="post">
                <label>Old Password</label>
                <input type="password" name="old_pass" class="box" required>
                
                <label>New Password</label>
                <input type="password" name="new_pass" class="box" required>
                
                <label>Confirm Password</label>
                <input type="password" name="confirm_pass" class="box" required>
                
                <button type="submit" name="update_password" class="btn">Update Password</button>
            </form>
        </div>

        <div class="setting-card danger-zone">
            <h3><i class="fas fa-exclamation-triangle"></i> Reset Logs</h3>
            <p>Clear all history logs and reset dashboard charts. This cannot be undone.</p>
            
            <button type="button" class="btn-danger" onclick="openWarningModal()">Clear History</button>
        </div>

    </div>
</div>

<div id="warningModal" class="modal">
    <div class="modal-content" style="max-width: 400px; text-align: center; border-top: 5px solid #c0392b;">
        <br>
        <i class="fas fa-exclamation-circle" style="font-size: 60px; color: #c0392b; margin-bottom: 20px;"></i>
        <h2 style="color: #ffffffff; margin-bottom: 10px;">Are you sure?</h2>
        <p style="font-size: 16px; color: #ffffffff; margin-bottom: 25px;">
            This will permanently delete all your detection history and charts. This action cannot be undone!
        </p>
        
        <form action="" method="post">
            <div style="display: flex; gap: 10px;">
                <button type="button" class="btn" onclick="closeWarningModal()" style="background-color: #666; width: 50%;">Cancel</button>
                <button type="submit" name="clear_history" class="btn-danger" style="width: 50%; margin-top:0;">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>

<div id="calibrationModal" class="modal">
    <div class="modal-content" style="max-width: 600px; text-align: center;">
        <span class="close-modal" onclick="stopCalibration()">&times;</span>
        <h3>System Calibration</h3>
        <p id="instruction-text" style="font-size: 1.2rem; font-weight: bold; color: #333;">Initializing Camera...</p>
        
        <div style="position: relative; margin: 20px auto; width: 480px; height: 360px; background: #000;">
            <video id="input_video" style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
            <canvas id="output_canvas" style="position: absolute; left: 0; top: 0; width: 100%; height: 100%; transform: scaleX(-1);"></canvas>
        </div>
        
        <div id="progress-bar-container" style="width: 80%; background: #ddd; margin: 0 auto; display:none; border-radius: 5px;">
            <div id="progress-bar" style="width: 0%; height: 20px; background: #4CAF50; border-radius: 5px;"></div>
        </div>
        
        <button id="action-btn" class="btn" style="margin-top: 15px; display:none;">Start</button>
    </div>
</div>

<div id="infoModal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close-modal" onclick="closeInfoModal()">&times;</span>
        <h3 id="info-title" style="margin-bottom:15px; color:#333;">Info</h3>
        
        <div class="info-content">
            <p id="info-desc">Description goes here.</p>
            <img id="info-img" src="" alt="Explanation Diagram">
        </div>
    </div>
</div>

<div id="successModal" class="modal">
    <div class="modal-content" style="max-width: 400px; text-align: center; border-top: 5px solid #4CAF50;">
        <br>
        <i class="fas fa-check-circle" style="font-size: 60px; color: #4CAF50; margin-bottom: 20px;"></i>
        <h2 style="color: #333; margin-bottom: 10px;">Done!</h2>
        <p style="font-size: 16px; color: #666; margin-bottom: 25px;">
            Calibration complete.<br>
            Please click <b>'Save Changes'</b> to update your data.
        </p>
        <button class="btn" onclick="closeSuccessModal()" style="width: 100%;">OK</button>
    </div>
</div>

<script src="js/script.js"></script>

</body>
</html>