<?php

session_start();

$main_stats = [
    ["label" => "Samples Collected", "value" => "93,06,883"],
    ["label" => "Tests Completed", "value" => "74,99,552"],
    ["label" => "SHC Generated", "value" => "1,10,26,995"]
];

$announcements = [
    ["date" => "14 Nov 2024", "text" => "Operational Guidelines for PM-RKVY Released"],
    ["date" => "23 Dec 2024", "text" => "Web Application Security Audit Compliance"],
    ["date" => "02 Jan 2025", "text" => "School Soil Health Programme - 1000 Schools"],
    ["date" => "10 Feb 2025", "text" => "New Soil Testing Labs accredited in Rajasthan"]
];

$nutrients = [
    "N" => ["high" => 20, "med" => 30, "low" => 50],
    "P" => ["high" => 35, "med" => 40, "low" => 25],
    "K" => ["high" => 15, "med" => 50, "low" => 35],
    "OC" => ["high" => 10, "med" => 20, "low" => 70]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soil health college project</title>
    <link rel="stylesheet" href="index-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

   <?php include 'header.php'; ?>

    <section class="hero-section">
        <div class="hero-content">
            <h2>Empowering Farmers with <br> Soil Insights</h2>
            <p>10+ million farmers empowered with data-driven insights to optimize yields and conserve resources.</p>
            <div class="cta-group">
                <a href="labs.php"><button class="btn btn-primary"><i class="fas fa-id-card"></i> Find Testing
                        Labs</button></a>
            </div>
        </div>
    </section>

    <div class="dashboard-wrapper">
        <div class="dashboard-grid">

            <div class="main-content">

                <div class="card" style="margin-bottom: 25px;">
                    <div class="card-header">
                        <h3>Soil Testing Progress (2025-26)</h3>
                        <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">Filter</button>
                    </div>
                    <div class="stats-row">
                        <?php foreach ($main_stats as $stat): ?>
                            <div class="stat-box">
                                <span class="stat-number"><?php echo $stat['value']; ?></span>
                                <span class="stat-label"><?php echo $stat['label']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Nutrient Landscape</h3>
                        <div style="font-size: 0.8rem; color: #666;">
                            <span style="color: var(--chart-high)">■ High</span>
                            <span style="color: var(--chart-med)">■ Med</span>
                            <span style="color: var(--chart-low)">■ Low</span>
                        </div>
                    </div>
                    <div class="nutrient-grid">
                        <?php foreach ($nutrients as $chem => $vals): ?>
                            <div class="nutrient-row">
                                <div class="nutrient-label"><?php echo $chem; ?></div>
                                <div class="progress-container">
                                    <div class="bar-high" style="width: <?php echo $vals['high']; ?>%"></div>
                                    <div class="bar-med" style="width: <?php echo $vals['med']; ?>%"></div>
                                    <div class="bar-low" style="width: <?php echo $vals['low']; ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <div class="sidebar">
                <div class="card" style="height: 100%;">
                    <div class="card-header">
                        <h3><i class="fas fa-bullhorn"></i> Announcements</h3>
                    </div>
                    <ul class="news-list">
                        <?php foreach ($announcements as $news): ?>
                            <li class="news-item">
                                <span class="news-date"><?php echo $news['date']; ?></span>
                                <div class="news-text"><?php echo $news['text']; ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="#" style="color: var(--primary-green); text-decoration: none; font-weight: bold;">View
                            All</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <section class="how-it-works-section">
        <div class="section-header">
            <h2>How It Works: AI-Driven Insights</h2>
            <p>We combine your local soil data with advanced weather analytics to deliver precise farming
                recommendations.</p>
        </div>

        <div class="steps-container">
            <div class="step-card">
                <div class="step-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="step-number">Step 1</div>
                <h3>Soil Testing</h3>
                <p>Upload your Soil Health Card or visit a nearby lab to get your baseline nutrient and pH metrics.</p>
            </div>

            <div class="step-card">
                <div class="step-icon" style="background-color: #e3f2fd; color: #1976d2;">
                    <i class="fas fa-cloud-sun-rain"></i>
                </div>
                <div class="step-number">Step 2</div>
                <h3>Weather & AI Integration</h3>
                <p>Our AI engines merge your soil profile with real-time local weather forecasts and historical climate
                    data.</p>
            </div>

            <div class="step-card">
                <div class="step-icon" style="background-color: #fbe9e7; color: var(--accent-orange);">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="step-number">Step 3</div>
                <h3>Actionable Insights</h3>
                <p>Receive precise fertilizer calculations and crop suitability reports designed to maximize your yield.
                </p>
            </div>
        </div>
    </section>

    <section class="info-section">
        <div class="info-card">
            <i class="fas fa-chart-line fa-2x" style="color: var(--accent-orange); margin-bottom: 15px;"></i>
            <h3>Scheme Progress</h3>
            <p style="color: #666; font-size: 0.9rem; margin-top: 10px;">Milestones achieved, farming transformed. See
                the impact.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-smile fa-2x" style="color: var(--accent-orange); margin-bottom: 15px;"></i>
            <h3>Success Stories</h3>
            <p style="color: #666; font-size: 0.9rem; margin-top: 10px;">Real farmer experiences, real results. Inspired
                by progress.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-flask fa-2x" style="color: var(--accent-orange); margin-bottom: 15px;"></i>
            <h3>Fertiliser Guide</h3>
            <p style="color: #666; font-size: 0.9rem; margin-top: 10px;">Right nutrients, better yields. Smarter farming
                decisions.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-video fa-2x" style="color: var(--accent-orange); margin-bottom: 15px;"></i>
            <h3>Training Videos</h3>
            <p style="color: #666; font-size: 0.9rem; margin-top: 10px;">Learn how to take soil samples and understand
                your card.</p>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h4>About SHC</h4>
                <p style="font-size: 0.9rem; line-height: 1.6;">
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptatum ad dolore labore, sapiente eum
                    ut laboriosam, accusamus ea tenetur delectus cupiditate sint consequuntur nesciunt quas, impedit
                    animi excepturi repudiandae magni?
                </p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="#">Privacy Policy</a>
                <a href="#">Site Map</a>
                <a href="#">Report an Issue</a>
                <a href="#">Link to Us</a>
            </div>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <p>Ph: +91-12345-67890</p>
                <p>Email: helpdesk@soilhealth.in</p>
                <div style="margin-top: 15px;">
                    <i class="fab fa-facebook fa-lg" style="margin-right: 10px;"></i>
                    <i class="fab fa-twitter fa-lg"></i>
                </div>
            </div>
        </div>
        <div class="bottom-bar">
            Designed, Developed and Maintained by Hemendra <br>
        </div>
    </footer>

</body>

</html>