<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <form method="post">

            <input type="text" name="myname"placeholder="Full Name"required>


            <input type="text" name="myphone" placeholder="Phone Number"required>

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

            <textarea name="special_request" placeholder="Special Request"></textarea>

            <button type="submit" name="ok">
                Edit Booking
            </button>

        </form>
</body>
</html>