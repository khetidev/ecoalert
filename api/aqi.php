<?php
// api/aqi.php — Fetch AQI data from AQICN, with 1-hour DB cache

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$city = trim($_GET['city'] ?? '');
$lat  = floatval($_GET['lat'] ?? 0);
$lng  = floatval($_GET['lng'] ?? 0);

if (!$city && (!$lat || !$lng)) {
    echo json_encode(['error' => 'city or lat/lng required']);
    exit;
}

$db = get_db();

// Check cache (1 hour = 3600 seconds)
$cache_key = $city ?: "{$lat},{$lng}";
$stmt = $db->prepare('SELECT data_json, fetched_at FROM aqi_cache WHERE city_name = ?');
$stmt->bind_param('s', $cache_key);
$stmt->execute();
$cached = $stmt->get_result()->fetch_assoc();

if ($cached && (time() - strtotime($cached['fetched_at'])) < 3600) {
    echo $cached['data_json'];
    exit;
}

// Fetch from AQICN
if ($city) {
    $url = "https://api.waqi.info/feed/" . urlencode($city) . "/?token=" . AQICN_API_KEY;
} else {
    $url = "https://api.waqi.info/feed/geo:{$lat};{$lng}/?token=" . AQICN_API_KEY;
}

$response = @file_get_contents($url);
if (!$response) {
    echo json_encode(['error' => 'Failed to fetch AQI data']);
    exit;
}

$data = json_decode($response, true);

if ($data['status'] !== 'ok') {
    echo json_encode(['error' => 'AQI data unavailable for this location']);
    exit;
}

$result = [
    'city'  => $data['data']['city']['name'] ?? $city,
    'aqi'   => $data['data']['aqi'],
    'level' => aqi_level($data['data']['aqi']),
    'color' => aqi_color($data['data']['aqi']),
    'dominantPollutant' => $data['data']['dominentpol'] ?? 'unknown',
    'iaqi'  => $data['data']['iaqi'] ?? [],
    'time'  => $data['data']['time']['s'] ?? null,
];

$json = json_encode($result);

// Upsert cache
$stmt = $db->prepare('INSERT INTO aqi_cache (city_name, lat, lng, aqi, data_json)
                      VALUES (?, ?, ?, ?, ?)
                      ON DUPLICATE KEY UPDATE aqi=VALUES(aqi), data_json=VALUES(data_json), fetched_at=NOW()');
$aqi_val = $result['aqi'];
$stmt->bind_param('sddis', $cache_key, $lat, $lng, $aqi_val, $json);
$stmt->execute();

echo $json;

// ─── Helpers ────────────────────────────────────────────────

function aqi_level(int $aqi): string {
    if ($aqi <= 50)  return 'Good';
    if ($aqi <= 100) return 'Moderate';
    if ($aqi <= 150) return 'Unhealthy for Sensitive Groups';
    if ($aqi <= 200) return 'Unhealthy';
    if ($aqi <= 300) return 'Very Unhealthy';
    return 'Hazardous';
}

function aqi_color(int $aqi): string {
    if ($aqi <= 50)  return '#00e400';
    if ($aqi <= 100) return '#ffff00';
    if ($aqi <= 150) return '#ff7e00';
    if ($aqi <= 200) return '#ff0000';
    if ($aqi <= 300) return '#8f3f97';
    return '#7e0023';
}
