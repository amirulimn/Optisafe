<?php

include 'config/constant.php';
// NOTE: Ensure 'config.php' connects to the database and defines the variable $conn

// --- IOT TRIGGER: STOP RASPBERRY PI ---
// 1. Tell the database that the user is leaving.
// 2. The Raspberry Pi reads 'IDLE' and shuts down the camera.
if (isset($conn)) {
    $update_stop = "UPDATE system_control SET active_driver_id = NULL, system_status = 'IDLE' WHERE control_id = 1";
    mysqli_query($conn, $update_stop);
}

// --- STANDARD LOGOUT ---
session_unset();
session_destroy();

header('location:login.php');

?>