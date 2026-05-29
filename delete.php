<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $deleted = $_GET['id'];
    $mydb = new mysqli("localhost", "root", "", "hotel");
    $update = "delete from booking_table where user_name = '".$deleted."' ";
    $res = mysqli_query($mydb, $update);
    if($res == true){
        header("location: display.php");
    }
    
    ?>

</body>
</html>