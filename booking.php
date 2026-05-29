<!-- booking.html -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Room</title>

    <link rel="stylesheet" href="booking.css">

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
        <a href="index.php">Home</a>
        <a href="room.php">Rooms</a>
        <a href="booking.php">Booking</a>
        <a href="contact.php">Contact</a>
        <a href="#" class="btn">Login</a>
    </nav>

</header>

<!-- ================= BOOKING TITLE ================= -->

<section class="booking-title">

    <h1>Book Your Room</h1>

    <p>
        Fill the form below to reserve your luxury room.
    </p>

</section>

<!-- ================= BOOKING SECTION ================= -->

<section class="booking-section">

    <!-- LEFT IMAGE -->

    <div class="booking-image">

        <?php
           $myid = $_GET['id'];
           $db = new mysqli("localhost","root","","hotel");
           $select = "select * from room_table where id = $myid";
           $result = mysqli_query($db,$select);
            while($and = $result->fetch_assoc())
                {
            echo "<img src='".$and['image']."' alt='Hotel Room'>";
    }
        ?>
        

    </div>

    <!-- BOOKING FORM -->

    <div class="booking-form">

        <h2>Reservation Form</h2>

        <form method="post">

            <input type="text" name="myname"placeholder="Full Name"required>


            <input type="text" name="myphone" maxlength="10" placeholder="Phone Number"required>

            <label>Check In Date</label>

            <input type="date" name="mydate" required>

            <label>Check Out Date</label>

            <input type="date" name="mycheckout" required>

            <select  name="room_type"required>

                <option value="">
                    Select Room Type
                </option>

                <option value="deluxe">
                    Deluxe Room
                </option>

                <option value="family">
                    Family Room
                </option>

                <option value="luxury">
                    Luxury Suite
                </option>

            </select>

            <select  name="guests" required>

                <option value="">
                    Number of Guests
                </option>

                <option value="1 guest">1 Guest</option>
                <option value="2 guests">2 Guests</option>
                <option value="3 guests">3 Guests</option>
                <option value="4 guests">4 Guests</option>

            </select>

            <textarea name="special_request"
            placeholder="Special Request"></textarea>

            <button type="submit" name="ok">
                Confirm Booking
            </button>

        </form>
      <?php
      if(isset($_POST['ok'])){
        $myname = $_POST['myname'];
        $myphone = $_POST['myphone'];
        $mydate = $_POST['mydate'];
        $mycheckout = $_POST['mycheckout'];
        $room_type = $_POST['room_type'];
        $myguests = $_POST['guests'];    
        $myrequest = $_POST['special_request'];
        $mydb = new mysqli("localhost","root","","hotel");
        $insert = "insert into booking_table values('$myname','$mydate','$mycheckout','$myphone','$myguests','$room_type','$myrequest')";
        $res = mysqli_query($mydb,$insert);
        if($res)
                {
            echo "Booking Confirmed";
        }
        else
            {
            echo "Booking Failed";
        }



      }
      ?>
    </div>

</section>

<!-- ================= FACILITIES ================= -->

<section class="facilities">

    <h2>Why Choose Our Hotel?</h2>

    <div class="facility-container">

        <div class="facility-card">

            <i class="fa-solid fa-wifi"></i>

            <h3>Free WiFi</h3>

            <p>
                High-speed internet access in all rooms.
            </p>

        </div>

        <div class="facility-card">

            <i class="fa-solid fa-utensils"></i>

            <h3>Restaurant</h3>

            <p>
                Delicious food with premium quality service.
            </p>

        </div>

        <div class="facility-card">

            <i class="fa-solid fa-person-swimming"></i>

            <h3>Swimming Pool</h3>

            <p>
                Enjoy our luxury swimming pool anytime.
            </p>

        </div>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer>

    <p>
        © 2026 Luxury Hotel | All Rights Reserved
    </p>

</footer>

</body>
</html>