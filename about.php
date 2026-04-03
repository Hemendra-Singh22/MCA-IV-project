<?php

session_start();

$milestones = [
    ["year" => "2025", "title" => "Project Inception", "desc" => "Started with a vision to digitize soil health records."],
    ["year" => "2025", "title" => "Data Integration", "desc" => "Began combining local weather patterns with soil test results."],
    ["year" => "2026", "title" => "Smart Insights Launch", "desc" => "Implemented advanced algorithmic models to provide predictive crop suggestions."],
    ["year" => "2027", "title" => "Statewide Expansion", "desc" => "Scaling our network of accredited testing labs across the region."]
];

$core_values = [
    ["icon" => "fas fa-leaf", "title" => "Sustainability", "text" => "Promoting practices that keep our earth fertile for generations."],
    ["icon" => "fas fa-microchip", "title" => "Innovation", "text" => "Leveraging advanced data models to turn raw numbers into actionable farming strategies."],
    ["icon" => "fas fa-hands-helping", "title" => "Empowerment", "text" => "Putting easy-to-understand, vital information directly into the hands of farmers."]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Soil Health Project</title>
    <link rel="stylesheet" href="index-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(rgba(34, 139, 34, 0.8), rgba(0, 100, 0, 0.9)), url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            color: white;
            padding: 100px 20px;
            text-align: center;
            border-bottom: 5px solid var(--accent-orange, #f39c12);
        }

        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .about-hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .section-container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 40px;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 4px;
            background: #27ae60;
            display: block;
            margin: 15px auto 0;
            border-radius: 2px;
        }


        .mission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .mission-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }


        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .value-card {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            border-top: 4px solid transparent;
        }

        .value-card:hover {
            transform: translateY(-10px);
            border-top-color: #27ae60;
        }

        .value-card i {
            color: #27ae60;
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .value-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .value-card p {
            color: #666;
            line-height: 1.6;
        }


        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            width: 4px;
            height: 100%;
            background: #e0e0e0;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .timeline-item {
            margin-bottom: 40px;
            position: relative;
            width: 50%;
            padding-right: 40px;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
            padding-left: 40px;
            padding-right: 0;
        }

        .timeline-dot {
            position: absolute;
            right: -12px;
            top: 10px;
            width: 24px;
            height: 24px;
            background: #27ae60;
            border: 4px solid white;
            border-radius: 50%;
            z-index: 1;
            box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.2);
        }

        .timeline-item:nth-child(even) .timeline-dot {
            left: -12px;
        }

        .timeline-content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .timeline-year {
            color: #f39c12;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 10px;
            display: block;
        }

        .timeline-content h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .timeline-content p {
            color: #666;
            line-height: 1.5;
            font-size: 0.95rem;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <section class="about-hero">
        <h1>Cultivating Intelligence in Agriculture</h1>
        <p>We believe the future of farming lies beneath our feet. By combining traditional soil testing with modern
            data analytics, we are building a more resilient agricultural ecosystem.</p>
    </section>

    <section class="section-container">
        <div class="mission-grid">
            <div class="mission-text">
                <h2 style="font-size: 2.2rem; color: #2c3e50; margin-bottom: 20px;">Bridging the Gap Between Soil and
                    Code</h2>
                <p>The Soil Health Card initiative is more than just a government mandate; it is a technological bridge
                    for farmers. Historically, farmers relied on intuition. Today, we empower them with data.</p>
                <p>By collecting comprehensive soil nutrient profiles (N, P, K, and OC) and processing them alongside
                    dynamic weather data, our platform uses intelligent modeling to derive highly specific, actionable
                    agricultural insights. We remove the guesswork from fertilization, helping farmers optimize their
                    yield while minimizing ecological impact.</p>
            </div>
            <div class="mission-image"
                style="border-radius: 12px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); height: 100%; min-height: 300px;">
                <img src="https://picsum.photos/seed/farm/800/600" alt="Farmer using AI technology"
                    style="width: 100%; height: 100%; object-fit: cover; display: block;">
            </div>
        </div>
    </section>

    <section class="section-container" style="background-color: #f9fbf9; padding: 60px 40px; border-radius: 20px;">
        <h2 class="section-title">Our Core Pillars</h2>
        <div class="values-grid">
            <?php foreach ($core_values as $value): ?>
                <div class="value-card">
                    <i class="<?php echo $value['icon']; ?>"></i>
                    <h3><?php echo $value['title']; ?></h3>
                    <p><?php echo $value['text']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-container">
        <h2 class="section-title">Project Evolution</h2>
        <div class="timeline">
            <?php foreach ($milestones as $index => $milestone): ?>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-year"><?php echo $milestone['year']; ?></span>
                        <h4><?php echo $milestone['title']; ?></h4>
                        <p><?php echo $milestone['desc']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer style="background: #2c3e50; color: white; padding: 40px 20px; margin-top: 60px;">
        <div class="footer-container"
            style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
            <div class="footer-col">
                <h4 style="color: #f39c12; margin-bottom: 15px;">About SHC</h4>
                <p style="font-size: 0.9rem; line-height: 1.6; color: #ccc;">
                    Soil Health Card Scheme leverages data and intelligent modeling to assist governments in issuing
                    precise agricultural insights to farmers.
                </p>
            </div>
            <div class="footer-col">
                <h4 style="color: #f39c12; margin-bottom: 15px;">Contact Us</h4>
                <p style="color: #ccc;">Ph: +91-11-23381234</p>
                <p style="color: #ccc;">Email: helpdesk@soilhealth.in</p>
            </div>
        </div>
        <div
            style="text-align: center; padding-top: 30px; margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 0.85rem; color: #888;">
            Designed, Developed and Maintained by Hemendra.
        </div>
    </footer>

</body>

</html>