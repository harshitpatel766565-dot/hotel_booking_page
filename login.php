<!-- login.html -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link rel="stylesheet" href="login.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>
<section class="login-container">
    <div class="login-image">

        <div class="overlay">

            <h1>Luxury Hotel</h1>

            <p>
                Welcome back! Login to continue your booking experience.
            </p>

        </div>

    </div>

    <div class="login-form">

        <h2>Login Account</h2>

        <p>
            Please enter your details
        </p>

        <form method="post" >

            <div class="input-box">

                <i class="fa-solid fa-envelope"></i>

                <input type="email" name="myemail" placeholder="Email Address"required>

            </div>

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input type="password" name="mypassword" placeholder="Password" required>

            </div>

            <div class="options">

                <label>
                    <input type="checkbox">
                    Remember Me
                </label>

                <a href="#">
                    Forgot Password?
                </a>

            </div>

            <button name="ok">
                Login
            </button>

        </form>

        <div class="register-link">

            Don't have an account?

            <a href="register.php">Register </a>

        </div>

        <div class="social-login">

            <p>Or login with</p>

            <div class="social-icons">

                <a href="#">
                    <i class="fa-brands fa-google"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-twitter"></i>
                </a>

            </div>

        </div>

    </div>

</section>

<?php

if(isset($_POST['ok'])){

    $mye = $_POST['myemail'];
    $mypass = $_POST['mypassword'];

    $mydb = new mysqli("localhost","root","","hotel");
    $select = "SELECT * FROM user_table WHERE email='$mye' AND password='$mypass'";

    $res = mysqli_query($mydb, $select);
    // if(!$res){
    //     die("Query Failed : " . mysqli_error($mydb));
    // }

    if(mysqli_num_rows($res) > 0){
        // echo "login successful";
        header("location:index.php");
    }
    else{
        echo "login failed";
    }
}

?>

</body>
</html>