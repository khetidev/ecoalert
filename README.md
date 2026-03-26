# ecoalert

# 🌍 EcoAlert Africa

> Real-time environmental monitoring across Africa — air quality, weather, and climate data in one platform.

**Live:** [ecoalert.africa](https://ecoalert.africa)

---

## Overview

EcoAlert Africa is an open environmental monitoring web application that aggregates real-time air quality and weather data across African cities and regions. Built to make environmental data accessible to citizens, researchers, and policymakers across the continent.

The platform visualizes pollution levels, weather patterns, and environmental conditions using interactive maps — helping communities stay informed about the air they breathe and the environment around them.

---

## Features

- 🗺️ **Interactive Map** — Leaflet.js-powered map showing live environmental data across Africa
- 💨 **Air Quality Index (AQI)** — Real-time AQI data from AQICN for cities continent-wide
- 🌤️ **Weather Monitoring** — Temperature, humidity, wind speed, and conditions via OpenWeatherMap API
- 🌑 **Dark-themed UI** — Clean, readable interface optimized for data-heavy displays
- 👤 **User Authentication** — Secure session-based login with personalized welcome experience
- 🌍 **Africa-wide Coverage** — Not limited to Kenya — built for the entire African continent

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP |
| Database | MySQL |
| Frontend | JavaScript, HTML, CSS |
| Maps | Leaflet.js |
| Air Quality Data | AQICN API |
| Weather Data | OpenWeatherMap API |
| Hosting | Namecheap Shared Hosting |

---

## Why EcoAlert?

Africa is one of the most climate-vulnerable regions on Earth, yet accessible, localized environmental data remains scarce. Most global monitoring tools focus on Western cities. EcoAlert was built to close that gap — giving African communities the same quality of environmental awareness that citizens elsewhere take for granted.

---

## Getting Started

### Prerequisites

- PHP 7.4+
- MySQL 5.7+
- A web server (Apache/Nginx)
- API keys for [AQICN](https://aqicn.org/api/) and [OpenWeatherMap](https://openweathermap.org/api)

### Installation

```bash
# Clone the repository
git clone https://github.com/YOUR_USERNAME/ecoalert-africa.git
cd ecoalert-africa
```

1. Import the database schema from `/database/schema.sql`
2. Copy `config.example.php` to `config.php` and add your credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecoalert');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');

define('AQICN_API_KEY', 'your_aqicn_key');
define('OWM_API_KEY', 'your_openweathermap_key');
```

3. Upload to your web server or run locally with XAMPP/WAMP

---

## Project Structure

```
ecoalert-africa/
├── index.php               # Main entry point
├── config.php              # API keys & DB config (not committed)
├── config.example.php      # Config template
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── api/
│   ├── aqi.php             # AQICN data fetcher
│   └── weather.php         # OpenWeatherMap fetcher
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
├── database/
│   └── schema.sql
└── README.md
```

---

## Contributing

Contributions are welcome! If you want to add more African cities, improve the UI, or integrate additional environmental data sources:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/add-new-city`)
3. Commit your changes (`git commit -m 'Add Nairobi monitoring station'`)
4. Push and open a Pull Request

---

## Roadmap

- [ ] Push notifications for AQI alerts
- [ ] Historical data charts per location
- [ ] Mobile app (React Native)
- [ ] Community-submitted pollution reports
- [ ] Integration with government environmental agencies

---

## License

MIT License — free to use, modify, and distribute.

---

## Author

Built with ❤️ for Africa.  
[ecoalert.africa](https://ecoalert.africa)
