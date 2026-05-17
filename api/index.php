<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// API expiry
$expiryDate = strtotime('2026-04-06');
$currentDate = time();

if ($currentDate > $expiryDate) {
    echo json_encode([
        "success" => false,
        "message" => "API Expired! Contact @AbdulDevStoreBot for renewal",
        "credit" => "@Rytce",
        "channel" => "https://t.me/NEON_X_PUBLIC"
    ]);
    exit;
}

$remainingDays = floor(($expiryDate - $currentDate) / 86400);

define('OWNER_API_URL', 'https://tg2num-owner-api.vercel.app');

$userid = $_GET['userid'] ?? null;

if (!$userid) {
    echo json_encode([
        "success" => false,
        "message" => "Please provide a Telegram User ID",
        "credit" => "@RYTCE",
        "channel" => "https://t.me/NEOBLADE701",
        "api_valid_until" => "April 6, 2026",
        "days_remaining" => $remainingDays
    ]);
    exit;
}

// sanitize userid
$userid = preg_replace('/[^0-9]/', '', $userid);

$ownerApi = OWNER_API_URL . "?userid=" . $userid;

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $ownerApi,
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
        "credit" => "@RYTCE",
        "channel" => "https://t.me/NEOBLADE701",
        "api_valid_until" => "April 6, 2026",
        "days_remaining" => $remainingDays
    ]);
    exit;
}

$data = json_decode($response, true);

if (!$data || !isset($data['data'])) {
    echo json_encode([
        "success" => false,
        "message" => "No data found",
        "credit" => "@RYTCE",
        "channel" => "https://t.me/NEOBLADE701",
        "api_valid_until" => "April 6, 2026",
        "days_remaining" => $remainingDays
    ]);
    exit;
}

// final clean output
$output = [
    "success" => true,
    "credit" => "@RYTCE",
    "channel" => "https://t.me/NEOBLADE701",
    "api_valid_until" => "April 6, 2026",
    "days_remaining" => $remainingDays,
    "result" => [
        "country" => $data['data']['country'] ?? null,
        "country_code" => $data['data']['country_code'] ?? null,
        "number" => $data['data']['number'] ?? null
    ]
];

echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
