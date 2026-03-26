// assets/js/app.js — EcoAlert Africa main map logic

const AFRICA_CENTER = [-8.7832, 34.5085];
const AFRICA_ZOOM   = 4;

// ─── African cities monitored by default ──────────────────────────────────
const DEFAULT_CITIES = [
  { name: 'Nairobi',       lat: -1.286389,  lng: 36.817223 },
  { name: 'Lagos',         lat:  6.524379,  lng: 3.379206  },
  { name: 'Cairo',         lat: 30.044420,  lng: 31.235712 },
  { name: 'Johannesburg',  lat: -26.204103, lng: 28.047305 },
  { name: 'Addis Ababa',   lat:  9.145000,  lng: 40.489674 },
  { name: 'Accra',         lat:  5.603717,  lng: -0.186964 },
  { name: 'Casablanca',    lat: 33.589886,  lng: -7.603869 },
  { name: 'Kampala',       lat:  0.347596,  lng: 32.582520 },
  { name: 'Dar es Salaam', lat: -6.792354,  lng: 39.208328 },
  { name: 'Khartoum',      lat: 15.500654,  lng: 32.559899 },
];

let map, infoPanel;

document.addEventListener('DOMContentLoaded', () => {
  initMap();
  loadDefaultCities();
  bindSearch();
  infoPanel = document.getElementById('info-panel');
});

// ─── Map init ─────────────────────────────────────────────────────────────
function initMap() {
  map = L.map('map', { center: AFRICA_CENTER, zoom: AFRICA_ZOOM });

  L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '© OpenStreetMap contributors © CARTO',
    subdomains: 'abcd',
    maxZoom: 19
  }).addTo(map);

  map.on('click', (e) => {
    fetchDataForCoords(e.latlng.lat, e.latlng.lng);
  });
}

// ─── Load default city markers ────────────────────────────────────────────
async function loadDefaultCities() {
  for (const city of DEFAULT_CITIES) {
    try {
      const aqi = await fetchAQI({ city: city.name });
      if (aqi && !aqi.error) {
        addAQIMarker(aqi, city.lat, city.lng);
      }
    } catch (e) {
      console.warn(`Could not load AQI for ${city.name}`, e);
    }
  }
}

// ─── Add AQI circle marker to map ─────────────────────────────────────────
function addAQIMarker(aqi, lat, lng) {
  const marker = L.circleMarker([lat, lng], {
    radius: 14,
    fillColor: aqi.color,
    color: '#fff',
    weight: 2,
    opacity: 0.9,
    fillOpacity: 0.85,
  }).addTo(map);

  marker.bindTooltip(`
    <strong>${aqi.city}</strong><br>
    AQI: <strong>${aqi.aqi}</strong> — ${aqi.level}
  `, { direction: 'top', offset: [0, -10] });

  marker.on('click', () => {
    fetchDataForCoords(lat, lng, aqi.city);
  });
}

// ─── Fetch both AQI + Weather for a location ─────────────────────────────
async function fetchDataForCoords(lat, lng, cityName = '') {
  showPanelLoading();

  try {
    const [aqi, weather] = await Promise.all([
      fetchAQI({ lat, lng }),
      fetchWeather({ lat, lng }),
    ]);
    showInfoPanel(aqi, weather);
  } catch (e) {
    showPanelError('Could not load data for this location.');
  }
}

// ─── API calls ────────────────────────────────────────────────────────────
async function fetchAQI(params) {
  const qs = params.city
    ? `city=${encodeURIComponent(params.city)}`
    : `lat=${params.lat}&lng=${params.lng}`;
  const res = await fetch(`/api/aqi.php?${qs}`);
  return res.json();
}

async function fetchWeather(params) {
  const qs = params.city
    ? `city=${encodeURIComponent(params.city)}`
    : `lat=${params.lat}&lng=${params.lng}`;
  const res = await fetch(`/api/weather.php?${qs}`);
  return res.json();
}

// ─── Info panel ───────────────────────────────────────────────────────────
function showInfoPanel(aqi, weather) {
  const panel = document.getElementById('info-panel');

  if (!aqi || aqi.error) {
    panel.innerHTML = `<p style="color:var(--accent-red)">AQI data unavailable for this location.</p>`;
    panel.classList.add('visible');
    return;
  }

  panel.innerHTML = `
    <div class="info-panel-header">
      <div>
        <div class="info-city">${aqi.city}</div>
        ${weather && !weather.error ? `<div class="info-country">${weather.country}</div>` : ''}
      </div>
      <button class="close-panel" onclick="closePanel()">✕</button>
    </div>
    <div style="margin-bottom:12px">
      <span class="aqi-badge" style="background:${aqi.color}">AQI ${aqi.aqi}</span>
      <span style="margin-left:8px;font-size:0.85rem;color:var(--text-secondary)">${aqi.level}</span>
    </div>
    ${weather && !weather.error ? `
    <div class="info-grid">
      <div class="info-stat">
        <div class="info-stat-label">Temperature</div>
        <div class="info-stat-value">${weather.temp}°C</div>
      </div>
      <div class="info-stat">
        <div class="info-stat-label">Humidity</div>
        <div class="info-stat-value">${weather.humidity}%</div>
      </div>
      <div class="info-stat">
        <div class="info-stat-label">Wind</div>
        <div class="info-stat-value">${weather.wind_speed} km/h</div>
      </div>
      <div class="info-stat">
        <div class="info-stat-label">Conditions</div>
        <div class="info-stat-value" style="font-size:0.85rem;text-transform:capitalize">
          ${weather.description}
        </div>
      </div>
    </div>
    ` : ''}
    ${aqi.iaqi && Object.keys(aqi.iaqi).length ? `
    <div style="margin-top:14px;font-size:0.75rem;color:var(--text-secondary)">
      Pollutants: ${Object.entries(aqi.iaqi).map(([k,v]) => `${k.toUpperCase()}: ${v.v}`).join(' · ')}
    </div>
    ` : ''}
  `;

  panel.classList.add('visible');
}

function showPanelLoading() {
  const panel = document.getElementById('info-panel');
  panel.innerHTML = `<p style="color:var(--text-secondary);text-align:center">⏳ Loading...</p>`;
  panel.classList.add('visible');
}

function showPanelError(msg) {
  const panel = document.getElementById('info-panel');
  panel.innerHTML = `<p style="color:var(--accent-red)">${msg}</p>`;
  panel.classList.add('visible');
}

function closePanel() {
  document.getElementById('info-panel').classList.remove('visible');
}

// ─── Search ───────────────────────────────────────────────────────────────
function bindSearch() {
  const form  = document.getElementById('search-form');
  const input = document.getElementById('search-input');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const city = input.value.trim();
    if (!city) return;

    showPanelLoading();

    try {
      const [aqi, weather] = await Promise.all([
        fetchAQI({ city }),
        fetchWeather({ city }),
      ]);

      if (weather && !weather.error) {
        map.flyTo([weather.lat, weather.lng], 10, { duration: 1.2 });
        addAQIMarker(aqi, weather.lat, weather.lng);
      }

      showInfoPanel(aqi, weather);
    } catch (e) {
      showPanelError('City not found.');
    }
  });
}

// ─── Welcome popup auto-dismiss ───────────────────────────────────────────
const popup = document.getElementById('welcome-popup');
if (popup) {
  setTimeout(() => popup.remove(), 4200);
}
