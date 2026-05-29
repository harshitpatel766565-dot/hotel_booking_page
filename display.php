<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
    url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1400&auto=format&fit=crop');
    
    background-size:cover;
    background-position:center;
    min-height:100vh;
    padding:40px;
}

h1{
    text-align:center;
    color:white;
    margin-bottom:30px;
    font-size:40px;
    text-shadow:2px 2px 10px black;
}

.table-container{
    width:100%;
    overflow-x:auto;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(10px);
    border-radius:15px;
    padding:20px;
    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

thead{
    background:#d4af37;
    color:black;
}

th,td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

tbody tr:hover{
    background:rgba(255,255,255,0.1);
    transition:0.3s;
}

a{
    text-decoration:none;
    padding:8px 15px;
    border-radius:5px;
    color:white;
    font-weight:bold;
}

.delete-btn{
    background:red;
}

.edit-btn{
    background:green;
}

.delete-btn:hover{
    background:darkred;
}

.edit-btn:hover{
    background:darkgreen;
}

@media(max-width:768px){

    h1{
        font-size:28px;
    }

    th,td{
        padding:10px;
        font-size:14px;
    }

}
</style>
<body>
    <h1>Display user information</h1>

    <?php
    $mydb = new mysqli("localhost", "root", "", "hotel");
    $select = "select * from booking_table";
    $res = mysqli_query($mydb, $select);
    echo "<table>";
    echo "<thead><tr><th>user name</th><th>check In </th><th>check out</th><th>mobile no</th><th>number of guests</th><th>room type</th><th>request</th><th>Delete</th><th>Edit</th> </tr></thead>";
    echo "<tbody>";
     while($row = $res->fetch_assoc()){
         echo "<tr>
         <td>".$row['user_name']."</td>
         <td>".$row['check_in']."</td>
         <td>".$row['check_out']."</td>
         <td>".$row['mobile_number']."</td>
         <td>".$row['number_gu']."</td>
         <td>".$row['room_type']."</td>
         <td>".$row['request']."</td>
            <td><a href='delete.php?id=".$row['user_name']."'>Delete</a></td>
            <td><a href='edit.php?id=".$row['user_name']."'>Edit</a></td>
         

          </tr>";
         
     }
    echo "</tbody></table>";


?>
    
</body>
</html>