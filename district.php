<?php

session_start();

$current_page = 'district.php';

include 'db_connect.php';

$selected_district = "";
$labs = [];


if (isset($_GET['district']) && !empty($_GET['district'])) {
    $selected_district = trim($_GET['district']);
}

if ($selected_district != "") {

    $sql = "SELECT * FROM labs WHERE district = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selected_district);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $labs[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soil Testing Labs - <?php echo htmlspecialchars($selected_district); ?></title>

    <link rel="stylesheet" href="labs-style.css">
    <link rel="stylesheet" href="district.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <div
        style="background: #fff3cd; color: #856404; padding: 15px; text-align: center; border-bottom: 1px solid #ffeeba;">
        <strong>Debug Info:</strong>
        Searching for "<?php echo htmlspecialchars($selected_district); ?>" |
        Rows Found: <strong><?php echo $result->num_rows; ?></strong>
    </div>

    <header class="main-header">
        <div class="logo-area">
            <i class="fas fa-seedling fa-3x" style="color: var(--primary-green);"></i>
            <div class="logo-text">
                <h1>Soil Health Card</h1>
                <span>Healthy Earth, Greener Farm</span>
            </div>
        </div>
        <div class="logo-area">
            <img src="emblem.png" alt="Krishi Mitra AI Emblem" height="60" style="vertical-align: middle; margin-left: 20px;">
        </div>
    </header>

    <div class="nav-strip"></div>

    <div class="breadcrumb-bar">
        <i class="fas fa-home" style="margin-right: 8px;"></i>
        <span>STL (Soil Testing Labs) &nbsp; > &nbsp; <?php echo htmlspecialchars($selected_district); ?></span>
    </div>

    <div class="content-wrapper">
        <div class="labs-grid">

            <?php if (count($labs) > 0): ?>

                <?php foreach ($labs as $lab): ?>

                    <div class="lab-card">
                        <div class="card-content">
                            <h3 class="lab-name"><?php echo htmlspecialchars($lab['lab_name']); ?></h3>
                            <span class="lab-location"><?php echo htmlspecialchars($lab['district']); ?>, RAJASTHAN</span>

                            <div class="lab-info">
                                <div class="info-row">
                                    <i class="fas fa-phone-alt"></i>
                                    <span><?php echo htmlspecialchars($lab['phone']); ?></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-envelope"></i>
                                    <span><?php echo htmlspecialchars($lab['email']); ?></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($lab['address']); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="card-actions">
                            <?php if (!empty($lab['map_link'])): ?>
                                <a href="<?php echo htmlspecialchars($lab['map_link']); ?>" target="_blank" class="btn-text"
                                    style="text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                    View map <i class="fas fa-external-link-alt" style="font-size: 0.8rem;"></i>
                                </a>
                            <?php else: ?>
                                <button class="btn-text" disabled style="color: #ccc; cursor: default;">Map Unavailable</button>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php endforeach; ?>

           <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 40px; background: #fff; border-radius: 8px;">
                    <i class="fas fa-search" style="font-size: 2rem; color: #ddd; margin-bottom: 10px;"></i>
                    
                    <?php if ($selected_district == ""): ?>
                        <p style="color: #666; font-size: 1.1rem;">Please select a district from the menu to find nearby soil testing labs.</p>
                    <?php else: ?>
                        <p style="color: #666; font-size: 1.1rem;">No labs found in <strong><?php echo htmlspecialchars($selected_district); ?></strong>.</p>
                    <?php endif; ?>
                    
                </div>
            <?php endif; ?>

        </div>

        <div class="pagination">
            <button class="page-btn disabled"><i class="fas fa-chevron-left"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn disabled"><i class="fas fa-chevron-right"></i></button>
        </div>

    </div>

</body>

</html>