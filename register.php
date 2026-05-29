<!-- register.html -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <link rel="stylesheet" href="register.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!-- ================= REGISTER CONTAINER ================= -->

<section class="register-container">

    <!-- LEFT SIDE -->

    <div class="register-image">

        <div class="overlay">

            <h1>Luxury Hotel</h1>

            <p>
                Create your account and start booking luxury rooms.
            </p>

        </div>

    </div>

    <!-- RIGHT SIDE -->

    <div class="register-form">

        <h2>Create Account</h2>

        <p>
            Fill your details below
        </p>

        <form method="post" >

            <div class="input-box">

                <i class="fa-solid fa-user"></i>

                <input type="text" name = "myname"placeholder="Full Name"required>

            </div>

             <div class="input-box">

                <i class="fa-solid fa-phone"></i>

                <input type="tel"  name="myphone"laceholder="Phone Number"required maxlength="10">

            </div>

            <div class="input-box">

                <i class="fa-solid fa-envelope"></i>

                <input type="email" name="myemail"placeholder="Email Address"required>

            </div>

           

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input type="password" name="mypassword"placeholder="Password"required>

            </div>

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input type="password" name="mycpassword"placeholder="Confirm Password"required>

            </div>

            <button name="ok">
                Register
            </button>

        </form>

        <div class="login-link">

            Already have an account?

            <a href="login.php">
                Login
            </a>

        </div>

        <div class="social-register">

            <p>Or register with</p>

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
    $name = $_POST['myname'];
    $phone = $_POST['myphone'];
    $email = $_POST['myemail'];
    $password = $_POST['mypassword'];
    $cpassword = $_POST['mycpassword'];

    $mydb = new mysqli("localhost","root","","hotel");
    $insert = "insert into user_table values('$name', '$phone','$email','$password','$cpassword')";
    $res = mysqli_query($mydb,$insert);
    if($res){
        // echo "registration successful";
        header("location:login.php");
    }
    else{
        echo "registration failed";
    }
}
?>

</body>
</html>