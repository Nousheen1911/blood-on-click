<?php

session_start();
include "db.php";

if(!isset($_SESSION['bloodbank_id'])){
    header("Location: bloodbank_login.php");
    exit;
}

$query = "SELECT * FROM notifications
          WHERE user_type='Blood Bank'
          OR user_type='All Users'
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Blood Bank Notifications</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

       

        
        .main{
            margin-left:250px;
            padding:40px;
        }

        h1{
            text-align:center;
            color:#e60073;
            margin-bottom:30px;
        }

        .notification-box{
            background:white;
            padding:25px;
            margin-bottom:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            border-left:6px solid #6A0B36;
        }

        .notification-box h2{
            margin:0;
            color:#e60073;
            margin-bottom:10px;
        }

        .notification-box p{
            color:#444;
            line-height:28px;
            font-size:17px;
        }

        .no-data{
            text-align:center;
            color:red;
            font-size:22px;
            margin-top:40px;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Blood Bank Panel</h2>

    <a href="bloodbank_dashboard.php">Dashboard</a>

    <a href="bloodbank_profile.php">My Profile</a>

    <a href="bloodbank_requests.php">Blood Requests</a>

    <a href="bloodbank_notifications.php">Notifications</a>

    <a href="bloodbank_logout.php">Logout</a>

</div>

<div class="main">

    <h1>Notifications</h1>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

    <div class="notification-box">

        <h2>

            <?php echo $row['title']; ?>

        </h2>

        <p>

            <?php echo $row['notification']; ?>

        </p>

    </div>

<?php

}

}else{

    echo "<div class='no-data'>
          No Notifications Available
          </div>";

}

?>

</div>

</body>
</html>