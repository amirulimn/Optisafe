<?php
include('config/constant.php');

// 1. Security Check
if (session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['id_pengguna'])){
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['id_pengguna'];
header('Content-Type: application/json');

// 2. Fetch ALL Historical Data (Removed the 24-hour limit)
$query = "SELECT 
            COUNT(CASE WHEN status_amaran LIKE '%Drowsiness%' THEN 1 END) as drowsy_count,
            COUNT(CASE WHEN status_amaran LIKE '%Yawning%' THEN 1 END) as yawn_count,
            AVG(ear_val) as avg_ear,
            AVG(mar_val) as avg_mar,
            MAX(masa_dikesan) as last_seen
          FROM eventmicrosleep 
          WHERE id_Pengguna = '$user_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

$drowsy = $data['drowsy_count'] ?? 0;
$yawn = $data['yawn_count'] ?? 0;
$ear = round($data['avg_ear'], 2); 
$mar = round($data['avg_mar'], 2);
$last_seen = $data['last_seen'] ?? 'Never';

// 3. Configure Gemini API
$apiKey = 'AIzaSyAXcXeU1728wnmSSw8R7AyTxEBUMjhhxtQ'; 

// Using the correct model you identified earlier
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

// 4. Create the HISTORY Prompt
// We updated this to ask for a summary of habits, not just current state.
$prompt = "You are an AI safety analyst reviewing a driver's complete history. 
           
           Here is the historical data summary:
           - Total Drowsiness Events: $drowsy
           - Total Yawning Events: $yawn
           - Average Eye Openness (EAR): $ear (Lower is worse)
           - Average Mouth Openness (MAR): $mar (Higher is worse)
           - Last recorded event: $last_seen
           
           Based on this history, write a short 3-sentence summary. 
           1. Evaluate if the driver is generally 'Low Risk', 'Moderate Risk', or 'High Risk'.
           2. Mention if there is a pattern of fatigue.
           3. Give one long-term recommendation.";

// 5. Send Request
$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

$ch = curl_init($apiUrl);
// SSL FIXES FOR XAMPP
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["report" => "Connection Error: " . curl_error($ch)]);
    curl_close($ch);
    exit();
}

curl_close($ch);

// 6. Parse Response
$json = json_decode($response, true);

// Check for Google Errors
if (isset($json['error'])) {
    $errorMsg = $json['error']['message'];
    echo json_encode(["report" => "GOOGLE ERROR: " . $errorMsg]);
    exit();
}

// Check for Valid Text
if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
    $ai_message = $json['candidates'][0]['content']['parts'][0]['text'];
    
    // Clean up Markdown asterisks
    $ai_message = str_replace('*', '', $ai_message); 
    
    echo json_encode(["report" => $ai_message]);
} else {
    echo json_encode(["report" => "Model responded but no text found."]);
}
?>