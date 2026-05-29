<!-- rooms.html -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Rooms</title>

    <link rel="stylesheet" href="room.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!-- ================= HEADER ================= -->

<header>

    <div class="logo">
        Luxury Hotel
    </div>

    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="booking.php">Booking</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="login.php" class="btn-login">Login</a></li>
        </ul>
    </nav>

</header>

<!-- ================= TITLE ================= -->

<section class="room-title">

    <h1>Our Luxury Rooms</h1>

    <p>
        Choose your perfect room for a comfortable stay.
    </p>

</section>

<!-- ================= ROOMS ================= -->
<section class="rooms-container">
<?php
$db = new mysqli("localhost","root","","hotel");
$select = "select * from room_table";
$result = mysqli_query($db,$select);
while($and = $result->fetch_assoc())
    {
    echo "<div class='room-card'>
        <div class='room-image'>
            <div class='main-img'>
                <img src='".$and['image']."' alt='Room Image'>
            </div>
        </div>
        <div class='room-content'>
            <h2>".$and['room_name']."</h2>
            <p class='price'>$".$and['price']." per night</p>
            <p class='description'>Experience comfort and elegance in our premium ".$and['room_type'].".</p>
            <a href='booking.php' class='book-btn'>Book Now</a>
        </div>
    </div>";
    }
?>
</section>
<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-content">

        <div>
            <h3>Luxury Hotel</h3>
            <p>
                123 Main Street, City, Country <br>
                Phone: 9786867465<br>
                Email: info@luxuryhotel.com
            </p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <p><a href="index.php">Home</a></p>
            <p><a href="rooms.php">Rooms</a></p>
            <p><a href="booking.php">Booking</a></p>
        </div>

        <div class="footer-social">
            <h3>Follow Us</h3>
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-twitter"></i>
        </div>

    </div>

    <hr>

    <p class="copyright" style="text-align: center; margin-top: 20px;">
        © 2026 Luxury Hotel. All Rights Reserved.
    </p>

</footer>

<script>
    // Function to handle image gallery switching
    document.querySelectorAll('.room-card').forEach(card => {
        const mainImg = card.querySelector('.main-img img');
        const thumbnails = card.querySelectorAll('.room-thumbnails img');

        // Set first thumbnail as active by default
        if(thumbnails.length > 0) thumbnails[0].classList.add('active');

        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function() {
                // Add a simple fade effect
                mainImg.style.opacity = '0.5';
                
                setTimeout(() => {
                    mainImg.src = this.src;
                    mainImg.style.opacity = '1';
                }, 150);

                // Update active class
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>

</body>
</html>