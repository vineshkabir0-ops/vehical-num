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
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

$remainingDays = floor(($expiryDate - $currentDate) / 86400);

// API URL
define(
    'OWNER_API_URL',
    'https://users-xinfo-admin-six.vercel.app/api?key=qwertyuioplk847isuhnsiandj&type=vehhj'
);

// Get vehicle number
$term = $_GET['term'] ?? null;

if (!$term) {
    echo json_encode([
        "success" => false,
        "message" => "Please provide vehicle number",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn",
        "api_valid_until" => "April 6, 2027",
        "days_remaining" => $remainingDays
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// Clean input
$term = trim($term);
$term = urlencode($term);

// Final API URL
$apiUrl = OWNER_API_URL . "&term=" . $term;

// HTTP Context
$options = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: Mozilla/5.0\r\n",
        "timeout" => 30
    ]
];

$context = stream_context_create($options);

// Fetch API Response
$response = @file_get_contents($apiUrl, false, $context);

// Error handling
if ($response === false) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to fetch data",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn",
        "api_valid_until" => "April 6, 2027",
        "days_remaining" => $remainingDays
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// Decode JSON
$data = json_decode($response, true);

// Invalid response
if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "No data found",
        "credit" => "@botadminshere",
        "channel" => "https://t.me/Toxicadminn",
        "api_valid_until" => "April 6, 2027",
        "days_remaining" => $remainingDays
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// Final Output
$output = [
    "success" => true,
    "credit" => "@botadminshere",
    "channel" => "https://t.me/Toxicadminn",
    "api_valid_until" => "April 6, 2027",
    "days_remaining" => $remainingDays,
    "result" => $data['data'] ?? $data
];

// Return JSON
echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
