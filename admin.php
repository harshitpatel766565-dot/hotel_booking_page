<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Luxury Hotel</title>
    <link rel="stylesheet" href="login.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    
<!-- ================= HEADER ================= -->
<header style="background:#111; color:white; display:flex; justify-content:space-between; align-items:center; padding:20px 8%;">
    <div class="logo" style="font-size:30px; font-weight:bold;">
        Luxury Hotel <span style="font-size: 14px; color: orange;">Admin</span>
    </div>
    <nav>
        <a href="index.php" style="color:white; text-decoration:none; margin-left:20px;">Home</a>
    </nav>
</header>

<section class="login-container">
    <!-- LEFT SIDE (Image/Branding) -->
    <div class="login-image" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945'); background-size: cover;">
        <div class="overlay">
            <h1>Admin Panel</h1>
            <p>
                Secure access for authorized personnel only. 
                Please enter your administrator credentials.
            </p>
        </div>
    </div>

    <!-- RIGHT SIDE (Form) -->
    <div class="login-form">
        <h2>Admin Login</h2>
        <p>Access management and room controls</p>

        <form method="post">
            <div class="input-box">
                <i class="fa-solid fa-user-shield"></i>
                <input type="text" name="myid" placeholder="Admin ID" required>
            </div>

            <div class="input-box">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="mypass" placeholder="Password" required>
            </div>

            <button name="submit">
                Authorized Login
            </button>
        </form>

        <?php
        if(isset($_POST['submit'])){
            $myid = $_POST['myid'];
            $mypass = $_POST['mypass'];
            if($myid == "harshit@" && $mypass == "patel0909")
                {
                    header("location:admin_panel.php");
                }
                else
                {
                    echo "<p style='color: red; margin-top: 20px; text-align: center;'>
                            <i class='fa-solid fa-circle-exclamation'></i> Invalid ID or password
                          </p>";
                }
        }
        ?>

        <div class="register-link">
            <a href="index.php">
                <i class="fa-solid fa-arrow-left"></i> Back to Website
            </a>
        </div>
    </div>
</section>

<footer style="background:#111; color:white; text-align:center; padding:25px;">
    <p>© 2026 Luxury Hotel Admin Portal | Secure Session</p>
</footer>

</body>
</html>