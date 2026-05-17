<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// API expiry
$expiryDate = strtotime('2027-04-06');
$currentDate = time();

if ($currentDate > $expiryDate) {
    echo json_encode([
        "success" => false,
        "message" => "API Expired! Join: https://t.me/+14rDlunTEzwwZGY1 for renewal",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn"
    ]);
    exit;
}

$remainingDays = floor(($expiryDate - $currentDate) / 86400);

// NEW API URL
define('OWNER_API_URL', 'https://users-xinfo-admin-six.vercel.app/api?key=qwertyuioplk847isuhnsiandj&type=vehhj');

$term = $_GET['term'] ?? null;

if (!$term) {
    echo json_encode([
        "success" => false,
        "message" => "Please provide vehicle number",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn",
        "api_valid_until" => "April 6, 2027",
        "days_remaining" => $remainingDays
    ]);
    exit;
}

// sanitize input
$term = urlencode($term);

// Final API URL
$apiUrl = OWNER_API_URL . "&term=" . $term;

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_USERAGENT => 'Mozilla/5.0'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($response === false || $httpCode !== 200) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to fetch data",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn",
        "api_valid_until" => "April 6, 2027",
        "days_remaining" => $remainingDays
    ]);
    exit;
}

$data = json_decode($response, true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "No data found",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn",
        "api_valid_until" => "April 6, 2027",
        "days_remaining" => $remainingDays
    ]);
    exit;
}

// Final Output
$output = [
    "success" => true,
    "credit" => "@botadminshere",
    "channel" => "https://t.me/Toxicadminn",
    "api_valid_until" => "April 6, 2027",
    "days_remaining" => $remainingDays,
    "result" => $data
];

echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
