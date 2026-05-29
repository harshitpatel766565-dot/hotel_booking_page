<!-- index.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Hotel</title>

    <link rel="stylesheet" href="style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!-- ================= HEADER ================= -->

<header>

    <div class="logo">
   <a style='text-decoration:none;color:black;' href="admin.php">  Luxury Hotel</a>
    </div>

    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="room.php">Room</a></li>
            <!-- <li><a href="booking.php">Booking</a></li> -->
            <li><a href="contact.php">Contact</a></li>
            <li><a href="login.php" class="btn-login">Login</a></li>
        </ul>
    </nav>

</header>

<!-- ================= HERO SECTION ================= -->

<section class="hero">

    <div class="hero-content">
        <h1>Book Your Dream Hotel</h1>

        <p>
            Enjoy luxury rooms, swimming pool,
            delicious food and amazing services.
        </p>

        <a href="room.php" class="hero-btn">
            Explore Rooms
        </a>
    </div>

</section>

<!-- ================= ABOUT SECTION ================= -->

<section class="about">

    <div class="about-image">
        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945"
        alt="">
    </div>

    <div class="about-text">

        <h2>About Our Hotel</h2>

        <p>
            Our hotel offers world-class services with luxury rooms,
            beautiful interiors, swimming pool, spa, and restaurant facilities.
        </p>

        <p>
            We provide the best customer experience at affordable prices.
        </p>

    </div>

</section>

<!-- ================= SERVICES ================= -->

<section class="services">

    <h2>Our Services</h2>

    <div class="service-box">

        <div class="card">
            <i class="fa-solid fa-wifi"></i>
            <h3>Free WiFi</h3>
            <p>High speed internet in all rooms.</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-utensils"></i>
            <h3>Restaurant</h3>
            <p>Delicious food with premium quality.</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-person-swimming"></i>
            <h3>Swimming Pool</h3>
            <p>Relax and enjoy our luxury pool.</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-dumbbell"></i>
            <h3>Fitness Center</h3>
            <p>Modern gym with all facilities.</p>
        </div>

    </div>

</section>



<section class="rooms">

    <h2>Popular Rooms</h2>

    <div class="room-container">


        <div class="room-card">

           <a href="room.php"> <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427"
            alt=""></a>

             <div class="room-info">

                <h3>Deluxe Room</h3>

                <p>
                    Beautiful deluxe room with modern design.
                </p>

            </div>

        </div>


        <div class="room-card">

            <a href="room.php"><img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b"
            alt=""> </a>

             <div class="room-info">

                <h3>Luxury Suite</h3>

                <p>
                    Premium luxury suite with amazing view.
                </p>

                

                </div>

        </div>

        <!-- Room 3 -->
        <div class="room-card">

            <a href="room.php"><img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461"
            alt=""> </a>

            <div class="room-info">

                <h3>Family Room</h3>

                <p>
                    Comfortable family room for vacations.
                </p>

                

            </div> 

        </div>
        <div class="room-card">

            <a href="room.php"><img src="room2.jpg"
            alt=""> </a>
            <div class="room-info">

                <h3> Ultra Deluxe Room</h3>

                <p>
                    Premium luxury suite with amazing view.
                </p>

                

                </div>


            

        </div>
        <div class="room-card">

            <a href="room.php"><img src="room4.jpg"
            alt=""> </a>
            <div class="room-info">

                <h3>Luxury Suite</h3>

                <p>
                    Premium luxury suite with amazing view.
                </p>

                

                </div>


            

        </div>
        <div class="room-card">

            <a href="room.php"><img src="room5.jpg"
            alt=""> </a>
            <div class="room-info">

                <h3>family Room</h3>

                <p>
                    Premium luxury suite with amazing view.
                </p>

                

                </div>


            

        </div>
    </div>

</section>


<!-- 
<section class="testimonials">

    <h2>What Our Guests Say</h2>

    <div class="testimonial-box">

        <div class="testimonial">
            <p>
                "Amazing hotel experience with excellent service."
            </p>
            <h4>- Rahul Sharma</h4>
        </div>

        <div class="testimonial">
            <p>
                "Beautiful rooms and delicious food."
            </p>
            <h4>- Priya Patel</h4>
        </div>

        <div class="testimonial">
            <p>
                "Best hotel booking website project."
            </p>
            <h4>- Amit Verma</h4>
        </div>

    </div>

</section> -->

<!-- ================= CONTACT ================= -->

<!-- <section class="contact">

    <h2>Contact Us</h2>

    <form>

        <input type="text" placeholder="Your Name">

        <input type="email" placeholder="Your Email">

        <textarea placeholder="Your Message"></textarea>

        <button type="submit">
            Send Message
        </button>

    </form>

</section> -->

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

            <p><a href="#">Home</a></p>
            <p><a href="#">Rooms</a></p>
            <p><a href="#">Booking</a></p>
        </div>

        <div class="footer-social">
            <h3>Follow Us</h3>

            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-twitter"></i>
        </div>

    </div>

    <hr>

    <p class="copyright" style = "text-align: center; margin-top: 20px;">
        © 2026 Luxury Hotel. All Rights Reserved.
    </p>

</footer>

</body>
</html>