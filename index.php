<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

start_session();
$user      = current_user();
$new_login = $_SESSION['new_login'] ?? false;
unset($_SESSION['new_login']); // show welcome popup only once
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoAlert Africa — Environmental Monitoring</title>
    <meta name="description" content="Real-time air quality and weather monitoring across Africa">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- App CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>

<!-- ── Navbar ── -->
<nav class="navbar">
    <a href="/" class="navbar-brand">
        <span class="logo-icon">🌍</span>
        EcoAlert Africa
    </a>
    <div class="navbar-actions">
        <?php if ($user): ?>
            <span style="color:var(--text-secondary);font-size:0.85rem">
                <?= htmlspecialchars($user['username']) ?>
            </span>
            <a href="/auth/logout.php" class="btn btn-ghost">Sign Out</a>
        <?php else: ?>
            <a href="/auth/login.php"    class="btn btn-ghost">Sign In</a>
            <a href="/auth/register.php" class="btn btn-primary">Register</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ── Welcome Popup ── -->
<?php if ($new_login && $user): ?>
<div class="welcome-popup" id="welcome-popup">
    <div class="welcome-popup-icon">👋</div>
    <div class="welcome-popup-text">
        Welcome back, <strong><?= htmlspecialchars($user['username']) ?></strong>!<br>
        <span style="font-size:0.8rem;color:var(--text-secondary)">Africa's environment, in real time.</span>
    </div>
</div>
<?php endif; ?>

<!-- ── Search ── -->
<div class="search-container">
    <form class="search-bar" id="search-form">
        <input type="text" id="search-input"
               placeholder="Search any African city..."
               autocomplete="off">
        <button type="submit">🔍 Search</button>
    </form>
</div>

<!-- ── Map ── -->
<div id="map"></div>

<!-- ── Info Panel ── -->
<div class="info-panel" id="info-panel"></div>

<!-- ── Scripts ── -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="/assets/js/app.js"></script>

</body>
</html>
