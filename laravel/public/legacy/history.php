<?php
include('config/constant.php'); 

// Start session if not already running
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Security Check
if(!isset($_SESSION['id_pengguna'])){
    header('location:login.php');
    exit();
}

$id_Pengguna = $_SESSION['id_pengguna'];

/* =========================================
   AJAX HANDLER (Called by Load More Button)
   ========================================= */
if (isset($_POST['offset']) && isset($_POST['limit'])) {
    
    $offset = intval($_POST['offset']);
    $limit  = intval($_POST['limit']);

    $query = "SELECT masa_dikesan, status_amaran, drowsiness_frames, image_event 
              FROM `eventmicrosleep` 
              WHERE id_Pengguna = '$id_Pengguna' 
              ORDER BY masa_dikesan DESC 
              LIMIT $limit OFFSET $offset";
              
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)){
            
            // A. Format Date & Time
            $datetime = new DateTime($row['masa_dikesan']); 
            $display_date = $datetime->format('Y-m-d');
            $display_time = $datetime->format('H:i:s'); 
            $frames = $row['drowsiness_frames'];
            $severity_text = strtoupper($row['status_amaran']);
            
            // B. Button Logic
            $btn_html = '<span class="no-img">-</span>';
            $img_data = $row['image_event']; 

            if (!empty($img_data)) {
                 // 1. Legacy Check
                 if (strpos($img_data, 'captures/') === 0) {
                     if (file_exists($img_data)) {
                          $btn_html = "<button class='view-btn' data-src='$img_data' onclick='showImage(this)'><i class='fas fa-eye'></i> View</button>";
                     }
                 } 
                 // 2. Base64 Check
                 else {
                      $base64_src = "data:image/jpeg;base64," . $img_data;
                      $btn_html = "<button class='view-btn' data-src='$base64_src' onclick='showImage(this)'><i class='fas fa-eye'></i> View</button>";
                 }
            }
            
            // C. Severity Color Logic
            $severity_class = 'severity-low'; 
            if (stripos($row['status_amaran'], 'Drowsiness') !== false) {
                 $severity_class = 'severity-high'; // Red
            } elseif (stripos($row['status_amaran'], 'Yawning') !== false) {
                 $severity_class = 'severity-medium'; // Orange
            }

            // D. Output HTML Row
            echo '
            <div class="history-item">
                <div class="item-date">'.$display_date.'</div>
                <div class="item-time">'.$display_time.'</div>
                <div class="item-event">'.htmlspecialchars($frames).' Frames</div>
                <div class="item-severity '.$severity_class.'">'.$severity_text.'</div>
                <div class="item-action">'.$btn_html.'</div>
            </div>
            ';
        }
    }
    exit(); // Stop PHP here so we only return the rows to JS
}

/* =========================================
   NORMAL PAGE LOAD (Initial 10 items)
   ========================================= */
$limit = 10; 
$query = "SELECT masa_dikesan, status_amaran, drowsiness_frames, image_event 
          FROM `eventmicrosleep` 
          WHERE id_Pengguna = '$id_Pengguna' 
          ORDER BY masa_dikesan DESC 
          LIMIT $limit";

$select_history = mysqli_query($conn, $query);
$history_records = [];

if ($select_history && mysqli_num_rows($select_history) > 0){
    while($row = mysqli_fetch_assoc($select_history)){
        $history_records[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Event History | Optisafe</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style1.css">
   <link rel="icon" href="images/icon.png" type="image/png">

</head>

<body>

<?php include 'header.php'; ?>

    <?php 
    if(!empty($message)){
        foreach($message as $msg){
            echo '<div class="message"><span>'.$msg.'</span><i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
        }
    }
    ?>

    <div class="history-container">
        
        <div class="history-header">
            <h2 class="page-title" style="margin: 0; border: none;">
                Microsleep Event History
            </h2>

            <button onclick="generateReport()" class="btn-analyze">
                <i class="fas fa-robot"></i> AI-Generated Summary
            </button>
        </div>
        
        <div id="ai-report-content"></div>

        <section class="history-list" id="historyList">
            
            <div class="history-item header-row">
                <div class="item-date">Date</div>
                <div class="item-time">Time</div>
                <div class="item-event">Drowsy Frame</div>
                <div class="item-severity">Status</div>
                <div class="item-action">Image</div>
            </div>

            <?php 
            if (!empty($history_records)): 
                foreach($history_records as $record): 
                    // 1. Format Data
                    $datetime = new DateTime($record['masa_dikesan']); 
                    $display_date = $datetime->format('Y-m-d');
                    $display_time = $datetime->format('H:i:s'); 
                    $frames = $record['drowsiness_frames'];
                    $severity_text = strtoupper($record['status_amaran']);
                    
                    // 2. Button Logic
                    $btn_html = '<span class="no-img">-</span>';
                    $img_data = $record['image_event']; 

                    if (!empty($img_data)) {
                        // Legacy Check
                        if (strpos($img_data, 'captures/') === 0) {
                            if (file_exists($img_data)) {
                                 $btn_html = "<button class='view-btn' data-src='$img_data' onclick='showImage(this)'><i class='fas fa-eye'></i> View</button>";
                            }
                        } 
                        // Base64 Check
                        else {
                             $base64_src = "data:image/jpeg;base64," . $img_data;
                             $btn_html = "<button class='view-btn' data-src='$base64_src' onclick='showImage(this)'><i class='fas fa-eye'></i> View</button>";
                        }
                    }

                    // 3. Color Logic
                    $severity_class = 'severity-low'; 
                    if (stripos($record['status_amaran'], 'Drowsiness') !== false) {
                        $severity_class = 'severity-high';
                    } elseif (stripos($record['status_amaran'], 'Yawning') !== false) {
                        $severity_class = 'severity-medium';
                    }
            ?>
            
            <div class="history-item">
                <div class="item-date"><?php echo $display_date; ?></div>
                <div class="item-time"><?php echo $display_time; ?></div>
                <div class="item-event"><?php echo htmlspecialchars($frames) . ' Frames'; ?></div>
                <div class="item-severity <?php echo $severity_class; ?>"><?php echo $severity_text; ?></div>
                <div class="item-action"><?php echo $btn_html; ?></div>
            </div>

            <?php 
                endforeach; 
            else:
            ?>
                <p class="empty">No microsleep events have been recorded yet.</p>
            <?php endif; ?>

        </section>

        <?php if(count($history_records) == $limit): ?>
            <div style="text-align: center; margin-top: 20px;">
                <button class="load-more-btn" data-offset="<?php echo $limit; ?>">Load More</button>
            </div>
        <?php endif; ?>
    </div>

    <div id="myModal" class="modal">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="img01">
        <div id="caption">Event Snapshot</div>
    </div>

    <script src="js/script.js"></script>

</body>
</html>