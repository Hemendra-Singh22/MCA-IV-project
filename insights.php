<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$username = $_SESSION['Username'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Insights | Soil Health Card</title>
    <link rel="stylesheet" href="index-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .ai-card {
            background: var(--surface-white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--accent-orange);
            margin-bottom: 20px;
        }

        .dashboard-grid {
            align-items: flex-start;
        }

        .main-content,
        .sidebar {
            align-self: flex-start;
        }

        .sidebar .ai-card {
            height: auto !important;
            align-self: flex-start;
        }

        .chat-container {
            height: 350px;
            min-height: 350px;
            max-height: 350px;
            overflow-y: auto;
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            border: 1px solid var(--border-color);
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .chat-bubble {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 10px;
            font-size: 0.95rem;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .chat-user {
            background: #e3f2fd;
            color: #0d47a1;
            margin-left: auto;
            border-bottom-right-radius: 2px;
        }

        .chat-bot {
            background: #e8f5e9;
            color: var(--dark-green);
            margin-right: auto;
            border-bottom-left-radius: 2px;
            border: 1px solid #c8e6c9;
        }

        .live-weather {
            font-size: 0.85rem;
            color: #1976d2;
            font-weight: bold;
            background: #e3f2fd;
            padding: 5px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .custom-select {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            margin-top: 5px;
        }

        .health-bar {
            height: 12px;
            background: #ddd;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 8px;
            margin-bottom: 25px;
        }

        .health-fill {
            height: 100%;
            width: 0%;
            transition: 0.5s ease;
        }

        .confidence-box {
            font-size: 0.95rem;
            margin-top: 5px;
            margin-bottom: 15px;
            font-weight: 600;
            color: #555;
        }

        #aiAdviceText {
            white-space: pre-wrap;
            word-break: break-word;
            min-height: 72px;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="dashboard-wrapper" style="margin-top: 40px;">
        <div class="dashboard-grid">

            <div class="main-content">
                <div class="ai-card">
                    <h3 style="color: var(--dark-green); margin-bottom: 15px;"><i class="fas fa-microchip"></i> Crop Predictor</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">
                        Select your district to fetch live weather data. Optionally, upload a soil test report for personalized accuracy.
                    </p>

                    <div style="margin-bottom: 15px;">
                        <label style="font-weight:bold; font-size:0.9rem; color: var(--text-muted);">Select District:</label>
                        <select id="districtSelect" class="custom-select">
                            <option value="Ajmer">Ajmer</option>
                            <option value="Alwar">Alwar</option>
                            <option value="Balotra">Balotra</option>
                            <option value="Banswara">Banswara</option>
                            <option value="Baran">Baran</option>
                            <option value="Barmer">Barmer</option>
                            <option value="Beawar">Beawar</option>
                            <option value="Bharatpur">Bharatpur</option>
                            <option value="Bhilwara" selected>Bhilwara</option>
                            <option value="Bikaner">Bikaner</option>
                            <option value="Bundi">Bundi</option>
                            <option value="Chittorgarh">Chittorgarh</option>
                            <option value="Churu">Churu</option>
                            <option value="Dausa">Dausa</option>
                            <option value="Deeg">Deeg</option>
                            <option value="Deedwana-Kuchaman">Didwana-Kuchaman</option>
                            <option value="Dholpur">Dholpur</option>
                            <option value="Dungarpur">Dungarpur</option>
                            <option value="Gangapur-City">Gangapur City</option>
                            <option value="Hanumangarh">Hanumangarh</option>
                            <option value="Jaipur">Jaipur</option>
                            <option value="Jaipur-Rural">Jaipur-Rural</option>
                            <option value="Jaisalmer">Jaisalmer</option>
                            <option value="Jalore">Jalore</option>
                            <option value="Jhalawar">Jhalawar</option>
                            <option value="Jhunjhunu">Jhunjhunu</option>
                            <option value="Jodhpur">Jodhpur</option>
                            <option value="Jodhpur-Rural">Jodhpur-Rural</option>
                            <option value="Karauli">Karauli</option>
                            <option value="Khairthal-Tijara">Khairthal-Tijara</option>
                            <option value="Kota">Kota</option>
                            <option value="Kotputli-Behror">Kotputli-Behror</option>
                            <option value="Nagaur">Nagaur</option>
                            <option value="Neem_Ka_Thana">Neem Ka Thana</option>
                            <option value="Pali">Pali</option>
                            <option value="Phalodi">Phalodi</option>
                            <option value="Pratapgarh">Pratapgarh</option>
                            <option value="Rajsamand">Rajsamand</option>
                            <option value="Salumber">Salumber</option>
                            <option value="Sawai-Madhopur">Sawai Madhopur</option>
                            <option value="Sikar">Sikar</option>
                            <option value="Sirohi">Sirohi</option>
                            <option value="Ganganagar">Sri Ganganagar</option>
                            <option value="Tonk">Tonk</option>
                            <option value="Udaipur">Udaipur</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="font-weight:bold; font-size:0.9rem; color: var(--text-muted);">Upload Soil Report (Optional):</label>
                        <input type="file" id="reportFile" accept="image/*" style="margin-top: 5px; display: block; width: 100%;">
                    </div>

                    <button onclick="runAnalysis()" id="analyzeBtn" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-magic"></i> Analyze Data
                    </button>
                </div>

                <div id="resultsCard" class="ai-card" style="display: none; border-top-color: var(--primary-green);">
                    <div class="live-weather" id="weatherBadge"></div>
                    <div id="reportTypeBadge"
                        style="display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 0.85rem; color: white; font-weight: bold; margin-bottom: 15px; margin-left: 10px;">
                    </div>

                    <h3 style="margin-bottom: 5px;">Recommended Crop: <span id="cropResult" style="color: var(--primary-green);"></span></h3>

                    <div class="confidence-box">
                        <i class="fas fa-bullseye" style="color: #1976d2;"></i> Prediction Confidence: <span id="confidenceVal" style="color: #1976d2;"></span>%
                    </div>

                    <h4 style="margin-top: 20px; margin-bottom: 0;">Soil Health Score: <span id="soilHealthVal"></span>/100</h4>
                    <div class="health-bar">
                        <div id="healthFill" class="health-fill"></div>
                    </div>

                    <div class="stats-row" style="grid-template-columns: repeat(4, 1fr);">
                        <div class="stat-box"><span class="stat-number" id="n-val">0</span><span class="stat-label">Nitrogen</span></div>
                        <div class="stat-box"><span class="stat-number" id="p-val">0</span><span class="stat-label">Phosphorus</span></div>
                        <div class="stat-box"><span class="stat-number" id="k-val">0</span><span class="stat-label">Potassium</span></div>
                        <div class="stat-box"><span class="stat-number" id="ph-val">0</span><span class="stat-label">pH Level</span></div>
                    </div>

                    <div style="margin-top: 25px; padding: 20px; background: #e8f5e9; border-left: 4px solid var(--primary-green); border-radius: 8px;">
                        <h4 style="margin-top: 0; color: var(--dark-green); margin-bottom: 10px;">
                            <i class="fas fa-seedling"></i> AI Advisory Summary
                        </h4>
                        <p id="aiAdviceText"
                           style="margin-bottom: 0; font-size: 0.95rem; color: #2e7d32; line-height: 1.6; font-weight: 500;">
                        </p>
                    </div>
                </div>
            </div>

            <div class="sidebar">
                <div class="ai-card" style="display: flex; flex-direction: column;">
                    <h3 style="color: var(--dark-green); border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
                        <i class="fas fa-robot"></i> Krishi Mitra
                    </h3>

                    <div id="chatBox" class="chat-container">
                        <p style="text-align: center; color: var(--text-muted); margin-top: 50%;">Select a district and click Analyze to begin.</p>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <input type="text" id="chatInput" placeholder="Ask about fertilizers, weather..." class="custom-select" style="margin-top:0;" disabled>
                        <button onclick="sendMessage()" id="sendBtn" class="btn btn-primary" style="padding: 10px 20px;" disabled>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const sessionId = "farmer_" + Math.floor(Math.random() * 10000);
        const currentUserId = <?php echo json_encode($user_id); ?>;
        const chatBox = document.getElementById('chatBox');

        function appendMessage(sender, text, isUser) {
            const className = isUser ? 'chat-user' : 'chat-bot';
            const icon = isUser ? '<i class="fas fa-user"></i> You' : '<i class="fas fa-robot"></i> Krishi Mitra';
            if (chatBox.innerHTML.includes("click Analyze to begin")) chatBox.innerHTML = "";

            chatBox.innerHTML += `
                <div class="chat-bubble ${className}">
                    <strong style="display: block; margin-bottom: 5px; font-size: 0.8rem; opacity: 0.8;">${icon}</strong>
                    ${text}
                </div>`;
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function runAnalysis() {
            const fileInput = document.getElementById('reportFile');
            const district = document.getElementById('districtSelect').value;
            const analyzeBtn = document.getElementById('analyzeBtn');

            analyzeBtn.innerHTML = "<i class='fas fa-spinner fa-spin'></i> AI is Processing...";
            analyzeBtn.disabled = true;
            chatBox.innerHTML = "";

            let formData = new FormData();
            formData.append("session_id", sessionId);
            formData.append("user_id", currentUserId);
            formData.append("district", district);

            if (fileInput.files.length > 0) {
                formData.append("image", fileInput.files[0]);
            }

            try {
                let response = await fetch('http://127.0.0.1:5000/analyze', {
                    method: 'POST',
                    body: formData
                });

                let result = await response.json();

                if (response.ok) {
                    document.getElementById('resultsCard').style.display = 'block';

                    document.getElementById('cropResult').innerText = result.crop || "N/A";
                    document.getElementById('n-val').innerText = result.soil_data?.N ?? 0;
                    document.getElementById('p-val').innerText = result.soil_data?.P ?? 0;
                    document.getElementById('k-val').innerText = result.soil_data?.K ?? 0;
                    document.getElementById('ph-val').innerText = result.soil_data?.ph ?? 7.0;
                    document.getElementById('weatherBadge').innerHTML =
                        `<i class="fas fa-cloud-sun"></i> Live Weather: ${result.weather.temp}°C, Hum: ${result.weather.humidity}%`;

                    document.getElementById('confidenceVal').innerText = result.prediction_confidence || 0;
                    document.getElementById('soilHealthVal').innerText = result.soil_health || 0;

                    let healthScore = result.soil_health || 0;
                    let healthFill = document.getElementById("healthFill");
                    healthFill.style.width = healthScore + "%";

                    if (healthScore > 70) {
                        healthFill.style.background = "#2e7d32";
                    } else if (healthScore > 40) {
                        healthFill.style.background = "#f39c12";
                    } else {
                        healthFill.style.background = "#e74c3c";
                    }

                    const reportBadge = document.getElementById('reportTypeBadge');
                    if (result.is_personalized) {
                        reportBadge.innerText = "PERSONALIZED AI REPORT";
                        reportBadge.style.background = "#d84315";
                    } else {
                        reportBadge.innerText = "DISTRICT BASELINE REPORT";
                        reportBadge.style.background = "#2e7d32";
                    }

                    const adviceText = (result.message && result.message.trim())
                        ? result.message.trim()
                        : "AI advisory could not be generated. Please try again.";

                    document.getElementById('aiAdviceText').innerText = adviceText;
                    appendMessage('Krishi Mitra', adviceText, false);

                    document.getElementById('chatInput').disabled = false;
                    document.getElementById('sendBtn').disabled = false;

                } else {
                    alert("AI Error: " + (result.error || "Unknown error"));
                }
            } catch (error) {
                alert("Cannot connect to AI entity. Ensure app.py is running in the terminal.");
            } finally {
                analyzeBtn.innerHTML = "<i class='fas fa-magic'></i> Analyze Data";
                analyzeBtn.disabled = false;
            }
        }

        async function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            if (!message) return;

            appendMessage('You', message, true);
            input.value = '';

            try {
                let response = await fetch('http://127.0.0.1:5000/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: message, session_id: sessionId })
                });

                let result = await response.json();
                if (response.ok) appendMessage('Krishi Mitra', result.reply, false);
            } catch (error) {
                appendMessage('System', 'Connection error.', false);
            }
        }

        document.getElementById("chatInput").addEventListener("keypress", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                sendMessage();
            }
        });
    </script>
</body>

</html>