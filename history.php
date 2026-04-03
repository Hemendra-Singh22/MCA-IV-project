<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

include 'db_connect.php';

$user_id = (int)$_SESSION['user_id'];
$username = $_SESSION['Username'] ?? 'User';

$sql = "SELECT report_id, user_id, district, n_level, p_level, k_level, ph_level, predicted_crop, ai_advice, created_at
        FROM soil_reports
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My AI Reports | Soil Health Card</title>
    <link rel="stylesheet" href="index-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .history-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            min-height: 50vh;
        }

        .history-card {
            background: var(--surface-white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--primary-green);
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
        }

        .history-table th,
        .history-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            vertical-align: top;
            overflow: hidden;
        }

        .history-table th {
            background-color: #f1f5f9;
            color: var(--dark-green);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
        }

        .history-table tr:hover {
            background-color: #f8fafc;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        .crop-badge {
            background: #e8f5e9;
            color: var(--dark-green);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid #c8e6c9;
            display: inline-block;
        }

        .date-cell {
            width: 160px;
            white-space: normal;
            line-height: 1.35;
            word-break: break-word;
            font-size: 0.9rem;
        }

        .district-cell {
            width: 120px;
            white-space: nowrap;
        }

        .npk-cell {
            width: 170px;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .ph-cell {
            width: 70px;
            white-space: nowrap;
        }

        .crop-cell {
            width: 140px;
        }

        .advice-cell {
            width: auto;
        }

        .advice-full {
            font-size: 0.9rem;
            color: var(--text-muted);
            white-space: normal;
            overflow: visible;
            text-overflow: unset;
            word-break: break-word;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="history-container">
        <div class="history-card">
            <h2 style="color: var(--dark-green); margin-bottom: 10px;">
                <i class="fas fa-history"></i> My Soil Analysis History
            </h2>
            <p style="color: var(--text-muted);">View all your past soil reports and AI crop recommendations.</p>

            <?php if ($result->num_rows > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th class="date-cell">Date</th>
                                <th class="district-cell">District</th>
                                <th class="npk-cell">N-P-K Levels</th>
                                <th class="ph-cell">pH</th>
                                <th class="crop-cell">Recommended Crop</th>
                                <th class="advice-cell">AI Advice Snippet</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="date-cell">
                                        <?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?>
                                    </td>
                                    <td class="district-cell">
                                        <strong><?php echo htmlspecialchars($row['district']); ?></strong>
                                    </td>
                                    <td class="npk-cell">
                                        <?php echo number_format((float)$row['n_level'], 2) . ' - ' . number_format((float)$row['p_level'], 2) . ' - ' . number_format((float)$row['k_level'], 2); ?>
                                    </td>
                                    <td class="ph-cell">
                                        <?php echo number_format((float)$row['ph_level'], 2); ?>
                                    </td>
                                    <td class="crop-cell">
                                        <span class="crop-badge"><?php echo htmlspecialchars($row['predicted_crop'] ?? 'N/A'); ?></span>
                                    </td>
                                    <td class="advice-cell">
                                        <div class="advice-full" title="<?php echo htmlspecialchars($row['ai_advice'] ?? 'No AI advice available'); ?>">
                                            <?php echo htmlspecialchars($row['ai_advice'] ?? 'No AI advice available'); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h3>No Reports Found</h3>
                    <p>You haven't run any AI soil analyses yet. Head over to the AI Insights page to get started!</p>
                    <a href="insights.php" class="btn btn-primary" style="margin-top: 15px;">Run an Analysis</a>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>