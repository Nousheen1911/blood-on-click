<?php

session_start();
include "db.php";

if(!isset($_SESSION['bloodbank_id'])){
    header("Location: bloodbank_login.php");
    exit;
}

$id = $_SESSION['bloodbank_id'];

$query = "SELECT * FROM bloodbank_users WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

$stocks = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM blood_stocks")
);

$requests = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM blood_requests")
);

$notifications = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM notifications")
);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Blood Bank Dashboard</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

       

      
        .top-box{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            margin-bottom:30px;
        }

        .top-box h1{
            color:#6A0B36;
            margin:0;
        }

        .cards{
            display:flex;
            gap:25px;
            flex-wrap:wrap;
        }

        .card{
            background:white;
            width:250px;
            padding:30px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        .card h2{
            color:#6A0B36;
            font-size:40px;
            margin-bottom:10px;
        }

        .card p{
            color:#444;
            font-size:20px;
        }

        .profile-box{
            background:white;
            margin-top:30px;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        .profile-box h2{
            color:#6A0B36;
            margin-bottom:20px;
        }

        .info{
            font-size:18px;
            color:#444;
            margin-bottom:15px;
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

    <div class="top-box">

        <h1>

            Welcome,
            <?php echo $row['bank_name']; ?>

        </h1>

    </div>

    <div class="cards">

        <div class="card">

            <h2>

                <?php echo $stocks; ?>

            </h2>

            <p>Blood Stocks</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $requests; ?>

            </h2>

            <p>Blood Requests</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $notifications; ?>

            </h2>

            <p>Notifications</p>

        </div>

    </div>

    <div class="profile-box">

        <h2>Blood Bank Information</h2>

        <div class="info">

            <strong>Blood Bank:</strong>

            <?php echo $row['bank_name']; ?>

        </div>

        <div class="info">

            <strong>Email:</strong>

            <?php echo $row['email']; ?>

        </div>

        <div class="info">

            <strong>Phone:</strong>

            <?php echo $row['phone']; ?>

        </div>

        <div class="info">

            <strong>City:</strong>

            <?php echo $row['city']; ?>

        </div>

    </div>

</div>

</body>
</html>