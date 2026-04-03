<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Soil Health Card</title>
    <link rel="stylesheet" href="login2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <header class="main-header">
        <div class="logo-area">
            <i class="fas fa-seedling fa-3x" style="color: #22c55e;"></i>
            <div class="logo-text">
                <h1>Soil Health Card</h1>
                <span>Healthy Earth, Greener Farm</span>
            </div>
        </div>
    </header>

   <nav class="nav-bar">
    <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
          <li><a href="Login2.php" style="color: #f39c12; font-weight: bold;">Login</a></li>
        <li><a href="Login2.php" class="active">Login</a></li>
    </ul>
</nav>

    <div class="auth-hero">
        <div class="form-box">
            <div class="button-box">
                <div id="slide-btn"></div>
                <button type="button" class="toggle-btn" onclick="showLogin()">Log in</button>
                <button type="button" class="toggle-btn" onclick="showRegister()">Register</button>
            </div>

            <div class="social-icons">
                <i class="fab fa-instagram"></i>
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-twitter"></i>
            </div>

            <form action="insert1.php" method="post" id="login-form" class="input-group">
                <div class="input-container">
                    <input type="text" class="input-field" placeholder=" " required name="U-Name">
                    <label class="floating-label">User ID</label>
                </div>
                <div class="input-container">
                    <input type="password" class="input-field" placeholder=" " required name="U-Pass">
                    <label class="floating-label">Password</label>
                </div>
                <button type="submit" class="submit-btn">Log in</button>
            </form>

            <form action="insert.php" method="post" id="register-form" class="input-group">
                <div class="input-container">
                    <input type="text" class="input-field" placeholder=" " required name="U-Name">
                    <label class="floating-label">User ID</label>
                </div>
                <div class="input-container">
                    <input type="email" class="input-field" placeholder=" " required name="U-Email">
                    <label class="floating-label">Email</label>
                </div>
                <div class="input-container">
                    <input type="password" class="input-field" placeholder=" " required name="U-Pass">
                    <label class="floating-label">Create Password</label>
                </div>
                <button type="submit" class="submit-btn">Register</button>
            </form>
        </div>
    </div>

    <script>
        var loginForm = document.getElementById("login-form");
        var registerForm = document.getElementById("register-form");
        var slideBtn = document.getElementById("slide-btn");

        function showRegister() {
            loginForm.style.left = "-450px";
            registerForm.style.left = "40px";
            slideBtn.style.left = "110px";
        }

        function showLogin() {
            loginForm.style.left = "40px";
            registerForm.style.left = "450px";
            slideBtn.style.left = "0";
        }
    </script>
</body>
</html>