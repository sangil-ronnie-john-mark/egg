<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Egg Hatcher Monitoring System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Toggle Switch Styles */
        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
            background-color: #cbd5e1;
            border-radius: 15px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
       
        .toggle-switch.active {
            background-color: #22c55e;
        }
       
        .toggle-slider {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
       
        .toggle-switch.active .toggle-slider {
            transform: translateX(30px);
        }
       
        /* Floating Menu Styles */
        .fab-menu {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
        }
       
        .fab-button {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.3s;
        }
       
        .fab-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }
       
        .fab-button.active {
            transform: rotate(45deg);
        }
       
        .fab-options {
            position: absolute;
            bottom: 70px;
            right: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s;
        }
       
        .fab-options.show {
            opacity: 1;
            pointer-events: all;
        }
       
        .fab-option {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
       
        .fab-option:hover .fab-option-button {
            transform: scale(1.1);
        }
       
        .fab-option-button {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s;
        }
       
        .fab-label {
            background: white;
            padding: 8px 16px;
            border-radius: 24px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            white-space: nowrap;
        }
       
        /* Status Indicator Animation */
        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }
       
        .status-dot.online {
            background-color: #22c55e;
            animation: pulse 2s infinite;
        }
       
        .status-dot.offline {
            background-color: #ef4444;
        }
       
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
       
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
       
        /* Section scroll margin for floating menu offset */
        .section {
            scroll-margin-top: 2rem;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div id="app" class="p-4 pb-32">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6 section" id="monitor">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Egg Hatcher System</h1>
                        <p class="text-gray-600 mt-2">Raspberry Pi 4 Monitoring Dashboard</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="system-status-text" class="text-sm font-semibold text-gray-600">System Off</span>
                        <div
                            id="system-toggle"
                            onclick="toggleSystem()"
                            class="toggle-switch"
                        >
                            <div class="toggle-slider"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Monitoring Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Temperature Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-thermometer-half text-red-500 text-2xl"></i>
                            <h2 class="text-xl font-semibold text-gray-800">Temperature</h2>
                        </div>
                        <span class="text-sm text-gray-500">Target: 37.5°C</span>
                    </div>
                    <div id="temp-value" class="text-5xl font-bold mb-2 text-gray-400">0.0°C</div>
                    <div id="temp-fahrenheit" class="text-sm text-gray-600">32.0°F</div>
                    <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div id="temp-bar" class="h-full bg-gradient-to-r from-blue-400 to-red-500 transition-all" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Humidity Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-tint text-blue-500 text-2xl"></i>
                            <h2 class="text-xl font-semibold text-gray-800">Humidity</h2>
                        </div>
                        <span class="text-sm text-gray-500">Target: 55%</span>
                    </div>
                    <div id="humidity-value" class="text-5xl font-bold mb-2 text-gray-400">0.0%</div>
                    <div class="text-sm text-gray-600">DHT22 Sensor</div>
                    <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div id="humidity-bar" class="h-full bg-gradient-to-r from-yellow-400 to-blue-500 transition-all" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Egg Turning Status -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <i id="turning-icon" class="fas fa-sync text-purple-500 text-2xl"></i>
                            <h2 class="text-xl font-semibold text-gray-800">Egg Turning</h2>
                        </div>
                        <button
                            id="manual-turn-btn"
                            onclick="manualTurn()"
                            class="px-3 py-1 bg-purple-500 text-white text-sm rounded hover:bg-purple-600 transition-all"
                        >
                            Manual Turn
                        </button>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <div class="text-sm text-gray-600">Last Turn</div>
                            <div id="last-turn" class="text-lg font-semibold text-gray-800">--:--</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Next Turn</div>
                            <div id="next-turn" class="text-lg font-semibold text-gray-800">--:--</div>
                        </div>
                        <div class="text-sm text-gray-500">Every 2 hours</div>
                    </div>
                </div>

                <!-- Hatch Date Estimate -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fas fa-calendar-alt text-green-500 text-2xl"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Estimated Hatch Date</h2>
                    </div>
                    <div id="hatch-date" class="text-3xl font-bold text-green-600 mb-2">Not set</div>
                    <div id="days-remaining" class="text-2xl font-semibold text-gray-700 mb-2">21 days remaining</div>
                    <div class="text-sm text-gray-600 mb-3">21-day incubation period</div>
                    <div class="mt-2">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Development</span>
                            <span id="development-percent">0%</span>
                        </div>
                        <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                            <div id="development-bar" class="h-full bg-gradient-to-r from-green-400 to-green-600 transition-all" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Camera Monitoring -->
        <!-- Camera Monitoring -->
<div class="bg-white rounded-xl shadow-lg p-6 mb-6 section" id="camera">
  <div class="flex items-center justify-between mb-4">
    <div class="flex items-center gap-2">
      <i class="fas fa-camera text-indigo-500 text-2xl"></i>
      <h2 class="text-xl font-semibold text-gray-800">Camera Monitoring</h2>
    </div>
    <div class="flex gap-2">
      <button
        onclick="captureImage()"
        class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 transition-all"
      >
        <i class="fas fa-camera"></i> Snapshot
      </button>
      <button
        onclick="scanEggs()"
        class="px-3 py-1 bg-indigo-500 text-white text-sm rounded hover:bg-indigo-600 transition-all"
      >
        <i class="fas fa-microscope"></i> Scan Eggs
      </button>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Live Camera View -->
    <div class="border-2 border-gray-300 rounded-lg overflow-hidden bg-black relative">
      <div class="bg-gray-800 text-white p-2 text-sm font-semibold flex items-center justify-between">
        <span><i class="fas fa-video"></i> Live Feed</span>
        <span id="stream-status" class="text-xs flex items-center">
          <span class="status-dot online"></span> LIVE
        </span>
      </div>
      <div class="aspect-video flex items-center justify-center relative">
        <video id="camera-stream" autoplay playsinline class="w-full h-full object-contain"></video>

        <div id="stream-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 bg-gray-900 hidden">
          <i class="fas fa-video-slash text-6xl mb-3"></i>
          <p>Camera offline</p>
          <button
            onclick="startCamera()"
            class="mt-3 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm transition-all"
          >
            Retry
          </button>
        </div>
      </div>
    </div>

    <!-- Detection Results -->
    <div>
      <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="text-center p-4 bg-blue-50 rounded-lg">
          <div id="eggs-detected" class="text-3xl font-bold text-blue-600">0</div>
          <div class="text-sm text-gray-600 mt-1">Total</div>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-lg">
          <div id="viable-eggs" class="text-3xl font-bold text-green-600">0</div>
          <div class="text-sm text-gray-600 mt-1">Viable</div>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-lg">
          <div id="non-fertile-eggs" class="text-3xl font-bold text-red-600">0</div>
          <div class="text-sm text-gray-600 mt-1">Non-Fertile</div>
        </div>
      </div>

      <div class="bg-gray-50 rounded-lg p-4 mb-3">
        <div class="text-sm text-gray-600 mb-1">Last Scan</div>
        <div id="last-scan" class="text-lg font-semibold text-gray-800">Never</div>
      </div>

      <div id="scan-status" class="p-3 rounded-lg text-sm hidden"></div>
    </div>
  </div>
</div>

<script>
const video = document.getElementById('camera-stream');
const placeholder = document.getElementById('stream-placeholder');
const status = document.getElementById('stream-status');

// Start the camera
async function startCamera() {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
    video.srcObject = stream;
    video.play();
    placeholder.classList.add('hidden');
    status.innerHTML = '<span class="status-dot online"></span> LIVE';
  } catch (err) {
    console.error('Error accessing webcam:', err);
    placeholder.classList.remove('hidden');
    status.innerHTML = '<span class="status-dot offline"></span> OFFLINE';
  }
}

// Capture snapshot
function captureImage() {
  if (!video.srcObject) {
    alert('Camera not started!');
    return;
  }
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  canvas.getContext('2d').drawImage(video, 0, 0);
  const imageData = canvas.toDataURL('image/png');

  // Download the snapshot
  const link = document.createElement('a');
  link.href = imageData;
  link.download = 'snapshot.png';
  link.click();
}

// Example scanEggs function
function scanEggs() {
  if (!video.srcObject) {
    alert('Camera not started!');
    return;
  }
  // Here you can add egg detection logic (e.g., ML or simple image processing)
  document.getElementById('last-scan').textContent = new Date().toLocaleString();
  alert('Scanning eggs... (logic goes here)');
}

// Automatically start camera on page load
startCamera();
</script>

<style>
.status-dot {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  margin-right: 4px;
}
.status-dot.online {
  background-color: #22c55e;
}
.status-dot.offline {
  background-color: #ef4444;
}
</style>


            <!-- Component Controls -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6 section" id="controls">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Component Controls</h2>
                    <div class="flex items-center gap-3">
                        <span id="automation-status-text" class="text-sm font-semibold text-gray-600">Manual Mode</span>
                        <div
                            id="automation-toggle"
                            onclick="toggleAutomation()"
                            class="toggle-switch"
                        >
                            <div class="toggle-slider"></div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Heater & Bulbs -->
                    <div class="p-4 rounded-lg border-2 transition-all bg-gray-100 border-gray-300" id="bulb-heater-control">
                        <div class="flex justify-center gap-2 mb-3">
                            <i class="fas fa-lightbulb text-2xl text-gray-400"></i>
                        </div>
                        <div class="text-sm font-semibold text-center mb-2">Heater</div>
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-xs text-gray-600 component-status">OFF</span>
                            <div
                                onclick="toggleComponent('bulb_heater')"
                                class="toggle-switch component-toggle"
                            >
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Humidity -->
                    <div class="p-4 rounded-lg border-2 transition-all bg-gray-100 border-gray-300" id="humidity-control">
                        <div class="flex justify-center mb-3">
                            <i class="fas fa-tint text-4xl text-gray-400"></i>
                        </div>
                        <div class="text-sm font-semibold text-center mb-2">Humidifier</div>
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-xs text-gray-600 component-status">OFF</span>
                            <div
                                onclick="toggleComponent('humidity')"
                                class="toggle-switch component-toggle"
                            >
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Fan -->
                    <div class="p-4 rounded-lg border-2 transition-all bg-gray-100 border-gray-300" id="fan-control">
                        <div class="flex justify-center mb-3">
                            <i class="fas fa-fan text-4xl text-gray-400"></i>
                        </div>
                        <div class="text-sm font-semibold text-center mb-2">Fan</div>
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-xs text-gray-600 component-status">OFF</span>
                            <div
                                onclick="toggleComponent('fan')"
                                class="toggle-switch component-toggle"
                            >
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">System Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <div class="text-gray-600">Last Update</div>
                        <div id="last-update" class="font-semibold text-gray-800">--:--</div>
                    </div>
                    <div>
                        <div class="text-gray-600">Update Interval</div>
                        <div class="font-semibold text-gray-800">3 seconds</div>
                    </div>
                    <div>
                        <div class="text-gray-600">Connection Status</div>
                        <div id="status-indicator" class="font-semibold text-green-600 flex items-center">
                            <span class="status-dot online"></span> Online
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button Menu -->
    <div class="fab-menu">
        <div class="fab-options" id="fab-options">
            <div class="fab-option" onclick="scrollToSection('monitor')">
                <div class="fab-label">Monitor</div>
                <div class="fab-option-button" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
            <div class="fab-option" onclick="scrollToSection('camera')">
                <div class="fab-label">Camera</div>
                <div class="fab-option-button" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-camera text-xl"></i>
                </div>
            </div>
            <div class="fab-option" onclick="scrollToSection('controls')">
                <div class="fab-label">Controls</div>
                <div class="fab-option-button" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <i class="fas fa-sliders-h text-xl"></i>
                </div>
            </div>
        </div>
        <div class="fab-button" id="fab-button" onclick="toggleFabMenu()">
            <i class="fas fa-bars text-2xl"></i>
        </div>
    </div>

    <script>
        let updateInterval;
        let fabMenuOpen = false;
       
        function updateUI() {
            fetch('api.php?action=get_state')
                .then(r => r.json())
                .then(state => {
                    // Temperature
                    const temp = parseFloat(state.temperature) || 0;
                    const tempF = (temp * 9/5 + 32).toFixed(1);
                    document.getElementById('temp-value').textContent = temp.toFixed(1) + '°C';
                    document.getElementById('temp-fahrenheit').textContent = tempF + '°F';
                    document.getElementById('temp-bar').style.width = Math.min(100, (temp / 40) * 100) + '%';
                   
                    // Update temperature color
                    const tempValue = document.getElementById('temp-value');
                    if (temp >= 37 && temp <= 38) {
                        tempValue.className = 'text-5xl font-bold mb-2 text-green-600';
                    } else if (temp > 0) {
                        tempValue.className = 'text-5xl font-bold mb-2 text-orange-600';
                    } else {
                        tempValue.className = 'text-5xl font-bold mb-2 text-gray-400';
                    }
                   
                    // Humidity
                    const hum = parseFloat(state.humidity) || 0;
                    document.getElementById('humidity-value').textContent = hum.toFixed(1) + '%';
                    document.getElementById('humidity-bar').style.width = hum + '%';
                   
                    // Update humidity color
                    const humValue = document.getElementById('humidity-value');
                    if (hum >= 50 && hum <= 60) {
                        humValue.className = 'text-5xl font-bold mb-2 text-blue-600';
                    } else if (hum > 0) {
                        humValue.className = 'text-5xl font-bold mb-2 text-orange-600';
                    } else {
                        humValue.className = 'text-5xl font-bold mb-2 text-gray-400';
                    }
                   
                    // Turning
                    document.getElementById('last-turn').textContent = formatTime(state.last_turn);
                    document.getElementById('next-turn').textContent = formatTime(state.next_turn);
                   
                    const turningIcon = document.getElementById('turning-icon');
                    if (state.is_turning == '1') {
                        turningIcon.classList.add('fa-spin');
                    } else {
                        turningIcon.classList.remove('fa-spin');
                    }
                   
                    // Hatch date
                    document.getElementById('hatch-date').textContent = formatDate(state.hatch_date);
                    document.getElementById('days-remaining').textContent = (state.days_remaining || 21) + ' days remaining';
                    document.getElementById('development-percent').textContent = (state.development || 0) + '%';
                    document.getElementById('development-bar').style.width = (state.development || 0) + '%';
                   
                    // Camera detection
                    document.getElementById('eggs-detected').textContent = state.eggs_detected || 0;
                    document.getElementById('viable-eggs').textContent = state.viable_eggs || 0;
                    document.getElementById('non-fertile-eggs').textContent = state.non_fertile_eggs || 0;
                    document.getElementById('last-scan').textContent = formatTime(state.last_scan) || 'Never';
                   
                    // System toggle
                    const systemToggle = document.getElementById('system-toggle');
                    const systemStatusText = document.getElementById('system-status-text');
                    if (state.system_active == '1') {
                        systemToggle.classList.add('active');
                        systemStatusText.textContent = 'System Active';
                        systemStatusText.className = 'text-sm font-semibold text-green-600';
                    } else {
                        systemToggle.classList.remove('active');
                        systemStatusText.textContent = 'System Off';
                        systemStatusText.className = 'text-sm font-semibold text-gray-600';
                    }
                   
                    // Components
                    updateComponentUI('bulb_heater', state.bulb_heater == '1');
                    updateComponentUI('humidity', state.humidity_on == '1');
                    updateComponentUI('fan', state.fan_on == '1');
                   
                    // Automation toggle
                    const autoToggle = document.getElementById('automation-toggle');
                    const autoStatusText = document.getElementById('automation-status-text');
                    if (state.automation == '1') {
                        autoToggle.classList.add('active');
                        autoStatusText.textContent = 'Auto Mode';
                        autoStatusText.className = 'text-sm font-semibold text-green-600';
                    } else {
                        autoToggle.classList.remove('active');
                        autoStatusText.textContent = 'Manual Mode';
                        autoStatusText.className = 'text-sm font-semibold text-gray-600';
                    }
                   
                    document.getElementById('last-update').textContent = new Date().toLocaleTimeString();
                    document.getElementById('status-indicator').innerHTML = '<span class="status-dot online"></span> Online';
                    document.getElementById('status-indicator').className = 'font-semibold text-green-600 flex items-center';
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('status-indicator').innerHTML = '<span class="status-dot offline"></span> Error';
                    document.getElementById('status-indicator').className = 'font-semibold text-red-600 flex items-center';
                });
        }
       
        function updateComponentUI(component, isActive) {
            const container = document.getElementById(component + '-control');
            const icons = container.querySelectorAll('i');
            const status = container.querySelector('.component-status');
            const toggle = container.querySelector('.component-toggle');
           
            const configs = {
                bulb_heater: {
                    active: 'bg-yellow-100 border-yellow-500',
                    inactive: 'bg-gray-100 border-gray-300',
                    iconActive: 'text-yellow-500',
                    iconInactive: 'text-gray-400'
                },
                humidity: {
                    active: 'bg-blue-100 border-blue-500',
                    inactive: 'bg-gray-100 border-gray-300',
                    iconActive: 'text-blue-500',
                    iconInactive: 'text-gray-400'
                },
                fan: {
                    active: 'bg-cyan-100 border-cyan-500',
                    inactive: 'bg-gray-100 border-gray-300',
                    iconActive: 'text-cyan-500',
                    iconInactive: 'text-gray-400'
                }
            };
           
            const config = configs[component];
           
            if (isActive) {
                container.className = `p-4 rounded-lg border-2 transition-all ${config.active}`;
                icons.forEach(icon => {
                    icon.className = icon.className.replace(/text-\w+-\d+/, config.iconActive);
                    if (component === 'fan') icon.classList.add('fa-spin');
                });
                status.textContent = 'ON';
                status.className = 'text-xs font-semibold component-status';
                toggle.classList.add('active');
            } else {
                container.className = `p-4 rounded-lg border-2 transition-all ${config.inactive}`;
                icons.forEach(icon => {
                    icon.className = icon.className.replace(/text-\w+-\d+/, config.iconInactive);
                    icon.classList.remove('fa-spin');
                });
                status.textContent = 'OFF';
                status.className = 'text-xs text-gray-600 component-status';
                toggle.classList.remove('active');
            }
        }
       
        function sendCommand(action, param = '') {
            fetch(`api.php?action=${action}&param=${param}`)
                .then(r => r.json())
                .then(() => setTimeout(updateUI, 500))
                .catch(err => console.error(err));
        }
       
        function toggleSystem() {
            sendCommand('toggle_system');
        }
       
        function toggleComponent(component) {
            sendCommand('toggle_component', component);
        }
       
        function toggleAutomation() {
            sendCommand('toggle_automation');
        }
       
        function manualTurn() {
            const btn = document.getElementById('manual-turn-btn');
            btn.disabled = true;
            btn.textContent = 'Turning...';
           
            sendCommand('manual_turn');
           
            setTimeout(() => {
                btn.disabled = false;
                btn.textContent = 'Manual Turn';
            }, 3000);
        }
       
        function captureImage() {
            showScanStatus('📸 Capturing...', 'info');
            fetch('api.php?action=capture_image')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showScanStatus('✓ Captured', 'success');
                    } else {
                        showScanStatus('✗ Failed', 'error');
                    }
                })
                .catch(() => showScanStatus('✗ Error', 'error'));
        }
       
        function scanEggs() {
            showScanStatus('🔄 Scanning... (10-15s)', 'info');
            fetch('api.php?action=scan_eggs')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showScanStatus(`✓ Found ${data.eggs_detected} eggs`, 'success');
                        updateUI();
                    } else {
                        showScanStatus('✗ Scan failed', 'error');
                    }
                })
                .catch(() => showScanStatus('✗ Error', 'error'));
        }
       
        function showScanStatus(message, type) {
            const status = document.getElementById('scan-status');
            status.classList.remove('hidden', 'bg-blue-100', 'text-blue-800', 'bg-green-100', 'text-green-800', 'bg-red-100', 'text-red-800');
           
            if (type === 'info') status.classList.add('bg-blue-100', 'text-blue-800');
            else if (type === 'success') status.classList.add('bg-green-100', 'text-green-800');
            else if (type === 'error') status.classList.add('bg-red-100', 'text-red-800');
           
            status.textContent = message;
            status.classList.remove('hidden');
           
            if (type !== 'info') setTimeout(() => status.classList.add('hidden'), 5000);
        }
       
        function handleStreamError() {
            document.getElementById('camera-stream').classList.add('hidden');
            document.getElementById('stream-placeholder').classList.remove('hidden');
            document.getElementById('stream-status').innerHTML = '<span class="status-dot offline"></span> OFFLINE';
        }
       
        function handleStreamLoad() {
            document.getElementById('camera-stream').classList.remove('hidden');
            document.getElementById('stream-placeholder').classList.add('hidden');
            document.getElementById('stream-status').innerHTML = '<span class="status-dot online"></span> LIVE';
        }
       
        function retryStream() {
            document.getElementById('camera-stream').src = 'http://localhost:5001/video_feed?t=' + Date.now();
        }
       
        function formatTime(timestamp) {
            if (!timestamp) return '--:--';
            const date = new Date(timestamp);
            return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        }
       
        function formatDate(timestamp) {
            if (!timestamp) return 'Not set';
            const date = new Date(timestamp);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }
       
        // Floating Action Button Menu
        function toggleFabMenu() {
            fabMenuOpen = !fabMenuOpen;
            const fabOptions = document.getElementById('fab-options');
            const fabButton = document.getElementById('fab-button');
           
            if (fabMenuOpen) {
                fabOptions.classList.add('show');
                fabButton.classList.add('active');
            } else {
                fabOptions.classList.remove('show');
                fabButton.classList.remove('active');
            }
        }
       
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                toggleFabMenu(); // Close menu after navigation
            }
        }
       
        // Close FAB menu when clicking outside
        document.addEventListener('click', function(event) {
            const fabMenu = document.querySelector('.fab-menu');
            if (fabMenuOpen && !fabMenu.contains(event.target)) {
                toggleFabMenu();
            }
        });
       
        // Start auto-update
        updateUI();
        updateInterval = setInterval(updateUI, 3000);
    </script>
</body>
</html>
