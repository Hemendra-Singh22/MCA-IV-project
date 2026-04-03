<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soil Testing Labs | Soil Health Card</title>
    <link rel="stylesheet" href="labs-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<?php include 'header.php'; ?>
    <div class="breadcrumb-bar">
        <i class="fas fa-home" style="margin-right: 8px;"></i>
        <span>STL (Soil Testing Labs)</span>
    </div>

    <div class="split-container">

        <div class="map-section">
            <iframe id="mapFrame" src="Map.html" title="Soil Testing Labs Map" class="no-scroll"></iframe>
        </div>

        <div class="filter-sidebar">
            <h3>Find Labs</h3>
            <form id="Form1" method="get" action="district.php" target="_blank">
                <div class="form-group">
                    <label for="state">State</label>
                    <select id="state" name="state" class="custom-select" disabled style="background-color: #eee;">
                        <option selected>Rajasthan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="district">District</label>
                    <select id="district" name="district" class="custom-select">
                        <option value="" disabled selected>Select District</option>
                        <option value="Ajmer">Ajmer</option>
                        <option value="Alwar">Alwar</option>
                        <option value="Balotra">Balotra</option>
                        <option value="Banswara">Banswara</option>
                        <option value="Baran">Baran</option>
                        <option value="Barmer">Barmer</option>
                        <option value="Beawar">Beawar</option>
                        <option value="Bharatpur">Bharatpur</option>
                        <option value="Bhilwara">Bhilwara</option>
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
                <button type="submit" class="btn-search">Search</button>
            </form>
        </div>

    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <div class="logo-area" style="margin-bottom: 20px;">
                    <img src="emblem.png" alt="Emblem" style="height: 50px;">
                    <div class="logo-text">
                        <h4>Krishi Mitra AI</h4>
                        <span>Designed for Farmers.<br> With the intention of being a reliable Friend of Farmers</span>
                    </div>
                </div>

                <div class="footer-links">
                    <a href="about.php">About us</a>
                </div>
            </div>

            <div class="footer-right">
                <p>Report an Issue</p>
                <p>+91 9309304048</p>

                <div class="contact-info">
                    Designed and Developed Hemendra.
                    <br>
                </div>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const districtSelect = document.getElementById('district');
            const iframe = document.getElementById('mapFrame');

            districtSelect.addEventListener('change', function () {
                const selectedValue = this.value;
                console.log("Dropdown changed to: " + selectedValue);

                if (iframe && iframe.contentWindow) {
                    iframe.contentWindow.postMessage(selectedValue, '*');
                }
            });
        });
    </script>
</body>

</html>