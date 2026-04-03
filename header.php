<?php
// Start the session only if one hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the current page path
$current_page = basename($_SERVER['PHP_SELF']);

// Helper function to apply active CSS effects dynamically
function getActiveStyle($page_name, $current_page) {
    if ($current_page === $page_name) {
        return 'style="color: #f39c12 !important; font-weight: bold;"'; 
    }
    return '';
}
?>

<header class="main-header">
    <div class="logo-area">
        <i class="fas fa-seedling fa-3x" style="color: var(--primary-green, #27ae60);"></i>
        <div class="logo-text">
            <h1>Krishi Mitra AI</h1>
            <span>Intelligent Soil Analysis</span>
        </div>
    </div>
    
    <div class="support">
        <img src="emblem.png" alt="Krishi Mitra AI Emblem" height="60" style="vertical-align: middle; margin-left: 20px;">
    </div>
</header>

<nav class="nav-bar">
    <ul class="nav-menu">
        <li><a href="index.php" <?php echo getActiveStyle('index.php', $current_page); ?>>Home</a></li>
        <li><a href="about.php" <?php echo getActiveStyle('about.php', $current_page); ?>>About Us</a></li>
        
        <?php if ($current_page === 'labs.php' || $current_page === 'district.php'): ?>
            <li><a href="labs.php" <?php echo getActiveStyle('labs.php', $current_page); ?>>Find Labs</a></li>
        <?php endif; ?>

        <li><a href="insights.php" <?php echo getActiveStyle('insights.php', $current_page); ?>>AI Insights</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="history.php" <?php echo getActiveStyle('history.php', $current_page); ?>>My History</a></li>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['Username']); ?>)</a></li>
        <?php else: ?>
            <li><a href="Login.php" <?php echo getActiveStyle('Login.php', $current_page); ?>>Login</a></li>
        <?php endif; ?>
    </ul>
</nav>