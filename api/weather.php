<?php
// api/weather.php — Fetch weather from OpenWeatherMap, with 30-min DB cache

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

// Check cache (30 minutes)
$cache_key = $city ?: "{$lat},{$lng}";
$stmt = $db->prepare('SELECT data_json, fetched_at FROM weather_cache WHERE city_name = ?');
$stmt->bind_param('s', $cache_key);
$stmt->execute();
$cached = $stmt->get_result()->fetch_assoc();

if ($cached && (time() - strtotime($cached['fetched_at'])) < 1800) {
    echo $cached['data_json'];
    exit;
}

// Fetch from OpenWeatherMap
$base = 'https://api.openweathermap.org/data/2.5/weather';
if ($city) {
    $url = "{$base}?q=" . urlencode($city) . "&appid=" . OWM_API_KEY . "&units=metric";
} else {
    $url = "{$base}?lat={$lat}&lon={$lng}&appid=" . OWM_API_KEY . "&units=metric";
}

$response = @file_get_contents($url);
if (!$response) {
    echo json_encode(['error' => 'Failed to fetch weather data']);
    exit;
}

$data = json_decode($response, true);

if (isset($data['cod']) && $data['cod'] !== 200) {
    echo json_encode(['error' => $data['message'] ?? 'Weather data unavailable']);
    exit;
}

$result = [
    'city'        => $data['name'],
    'country'     => $data['sys']['country'] ?? '',
    'temp'        => round($data['main']['temp']),
    'feels_like'  => round($data['main']['feels_like']),
    'humidity'    => $data['main']['humidity'],
    'description' => $data['weather'][0]['description'] ?? '',
    'icon'        => $data['weather'][0]['icon'] ?? '',
    'wind_speed'  => round($data['wind']['speed'] * 3.6, 1), // m/s → km/h
    'wind_deg'    => $data['wind']['deg'] ?? 0,
    'visibility'  => isset($data['visibility']) ? round($data['visibility'] / 1000, 1) : null,
    'lat'         => $data['coord']['lat'],
    'lng'         => $data['coord']['lon'],
];

$json = json_encode($result);

// Upsert cache
$stmt = $db->prepare('INSERT INTO weather_cache (city_name, lat, lng, data_json)
                      VALUES (?, ?, ?, ?)
                      ON DUPLICATE KEY UPDATE data_json=VALUES(data_json), fetched_at=NOW()');
$stmt->bind_param('sdds', $cache_key, $result['lat'], $result['lng'], $json);
$stmt->execute();

echo $json;
