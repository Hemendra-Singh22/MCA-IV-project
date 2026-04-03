<?php
session_start();
if (!isset($_SESSION['Pass_veri'])) {
    $_SESSION['Pass_veri'] = -1; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Soil Health Card</title>
    <link rel="stylesheet" href="index-style.css"> 
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="popup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <header class="main-header">
        <div class="logo-area">
            <i class="fas fa-seedling fa-3x" style="color: #27ae60;"></i>
            <div class="logo-text">
                <h1 style="color: var(--dark-green);">Krishi Mitra AI</h1>
                <span>Intelligent Soil Analysis</span>
            </div>
        </div>
        <div class="logo-area">
            <img src="emblem.png" alt="Krishi Mitra AI Emblem" height="60" style="vertical-align: middle; margin-left: 20px;">
            </div>
        </div>
    </header>

    <nav class="nav-bar">
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li> 
            <li><a href="Login.php" style="color: #f39c12; font-weight: bold;">Login</a></li>
        </ul>
    </nav>

    <?php if ($_SESSION['Pass_veri'] == 0): ?>
        <div class="popup active" id="popup-1">
            <div class="overlay" onclick="togglePopup()"></div>
            <div class="content">
                <div class="close-btn" onclick="togglePopup()">&times;</div>
                <i class="fas fa-exclamation-triangle fa-3x" style="color: #e74c3c; margin-top: 20px;"></i>
                <p>Authentication Failed:<br>Invalid Username or Password.</p>
            </div>
        </div>
    <?php $_SESSION['Pass_veri'] = -1; endif; ?>

    <div class="login-wrapper">
        <div class="form-box">
            
            <div class="button-box">
                <div id="btn"></div>
                <button type="button" class="toggle-btn" onclick="login()">Log in</button>
                <button type="button" class="toggle-btn" onclick="register()">Register</button>
            </div>

            <div class="Social-icons">
                <i class="fab fa-google"></i>
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-linkedin-in"></i>
            </div>

            <div class="forms-container">
                <form action="insert1.php" method="post" id="login" class="input-group">
                    <input type="text" class="input-field" placeholder="User ID" required name="U-Name">
                    <input type="password" class="input-field" placeholder="Password" required name="U-Pass">
                    <button type="submit" class="submit-btn">Sign In</button>
                </form>

                <form action="insert.php" method="post" id="register" class="input-group">
                    <input type="text" class="input-field" placeholder="User ID" required name="U-Name">
                    <input type="email" class="input-field" placeholder="Email ID" required name="U-Email">
                    <input type="password" class="input-field" placeholder="Password" required name="U-Pass">
                    <div class="checkbox-row" style="margin: 10px 0;">
                        <input type="checkbox" id="terms" class="check-box" required>
                        <label for="terms" style="font-size: 12px;">I accept the terms & conditions</label>
                    </div>
                    <button type="submit" class="submit-btn">Create Account</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        var x = document.getElementById("login");
        var y = document.getElementById("register");
        var z = document.getElementById("btn");

        function register() {
            x.style.left = "-450px";
            y.style.left = "40px";
            z.style.left = "120px";
            z.style.backgroundColor = "#e67e22"; 
        }
        function login() {
            x.style.left = "40px";
            y.style.left = "450px";
            z.style.left = "0";
            z.style.backgroundColor = "#27ae60";
        }
        function togglePopup() {
            document.getElementById("popup-1").classList.remove("active");
        }
    </script>
</body>
</html>