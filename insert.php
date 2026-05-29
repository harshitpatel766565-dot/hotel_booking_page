<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Room - Admin Panel</title>
    <link rel="stylesheet" href="login.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f4f4f4; padding-bottom: 80px; }
        .admin-header { background: #111; color: white; display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; }
        .insert-card { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .file-upload { margin-bottom: 25px; border: 1px solid #ccc; padding: 10px; border-radius: 5px; }
        .file-upload label { display: block; margin-bottom: 8px; color: gray; font-size: 14px; }
    </style>
</head>
<body>

<header class="admin-header">
    <div class="logo" style="font-size:30px; font-weight:bold;">
        Luxury Hotel <span style="font-size: 14px; color: orange;">Admin Panel</span>
    </div>
    <nav>
        <a href="index.php" style="color:white; text-decoration:none; margin-left:20px;">View Site</a>
        <a href="admin.php" style="color:orange; text-decoration:none; margin-left:20px;">Logout</a>
    </nav>
</header>

<div class="insert-card">
    <h2 style="font-size:30px; margin-bottom:10px; text-align:center;">Add New Room</h2>
    <p style="color:gray; margin-bottom:30px; text-align:center;">Fill in the details to list a new room on the website.</p>

    <form method="post" enctype="multipart/form-data">
        <div class="input-box">
            <i class="fa-solid fa-hashtag"></i>
            <input type="text" name="myid" placeholder="Room ID" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-bed"></i>
            <input type="text" name="myroom" placeholder="Room Name" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-dollar-sign"></i>
            <input type="text" name="myprice" placeholder="Price Per Night" required>
        </div>

        <div class="file-upload">
            <label><i class="fa-solid fa-image"></i> Select Room Image</label>
            <input type="file" name="myimg" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-tags"></i>
            <input type="text" name="roomtype" placeholder="Room Type (e.g. Deluxe, Family)" required>
        </div>

        <button name="ok">
            <i class="fa-solid fa-plus-circle"></i> Add Room to Database
        </button>
    </form>

    <?php
    if(isset($_POST['ok'])) {
        $myid = $_POST['myid'];
        $myroom = $_POST['myroom'];
        $myprice = $_POST['myprice'];
        
        $target = "image/".$_FILES['myimg']['name'];
        move_uploaded_file($_FILES['myimg']['tmp_name'], $target);

        $myroomtype = $_POST['roomtype'];

        $mydb = new mysqli("localhost","root","","hotel");
        $insert = "insert into room_table values($myid , '$myroom',$myprice,'$target','$myroomtype')";
        $res = mysqli_query($mydb,$insert);
        
        if($res) {
            echo "<p style='color: green; text-align: center; margin-top: 20px;'>
                    <i class='fa-solid fa-check-circle'></i> Room successfully added to the collection!
                  </p>";
        } else {
            echo "<p style='color: red; text-align: center; margin-top: 20px;'>
                    <i class='fa-solid fa-circle-xmark'></i> Error adding room. Please try again.
                  </p>";
        }
    }
    ?>
</div>
<!-- 
<footer style="background:#111; color:white; text-align:center; padding:25px; position: fixed; bottom: 0; width: 100%;">
    <p>© 2026 Luxury Hotel Management Console</p>
</footer> -->

</body>
</html>