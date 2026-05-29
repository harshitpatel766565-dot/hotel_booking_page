<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Admin Panel</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{

            background:
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
            url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1400&auto=format&fit=crop');

            background-size:cover;
            background-position:center;
            min-height:100vh;

            display:flex;
            height:100vh;
            overflow:hidden;
        }

        /* Sidebar */

        .sidebar{
            width:250px;
            background:#1e1e1e;
            padding:30px 20px;
            box-shadow:2px 0 10px rgba(0,0,0,0.5);
        }

        .sidebar h2{
            color:#d4af37;
            text-align:center;
            margin-bottom:40px;
            font-size:28px;
        }

        .sidebar a{
            display:block;
            text-decoration:none;
            background:#d4af37;
            color:black;
            padding:15px;
            margin-bottom:15px;
            border-radius:8px;
            text-align:center;
            font-weight:bold;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:white;
            transform:translateX(5px);
        }

        /* Right Side */

        .right-side{
            flex:1;
            padding:20px;
        }

        iframe{
            width:100%;
            height:100%;
            border:none;
            border-radius:10px;
            background:white;
        }

        /* Welcome Box */

        .welcome{
            height:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            font-size:45px;
            text-shadow:2px 2px 10px black;
        }

        @media(max-width:768px){

            body{
                flex-direction:column;
            }

            .sidebar{
                width:100%;
            }

            iframe{
                height:80vh;
            }

        }

    </style>

</head>

<body>

    <!-- Left Menu -->

    <div class="sidebar">

        <h2>Hotel Admin</h2>

       <a href="?page=insert.php"  target="myframe">Add Rooms</a>
       <a href="?page=display.php" target="myframe">View Bookings</a>

    </div>




    </div>

    <!-- Right Side -->

    <div class="right-side">

        <?php

        if(isset($_GET['page']))
        {
            $page = $_GET['page'];

            include($page);
        }
        else
        {
            echo "<div class='welcome'>
                    Welcome To Hotel Management System
                  </div>";
        }

        ?>

    </div>

</body>
</html>