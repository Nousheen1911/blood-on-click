<?php

session_start();
include "db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['donor_id'];

$query = "SELECT * FROM donors WHERE id='$id'";
$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>My Profile</title>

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

       
        .btn{
            display:inline-block;
            margin-top:25px;
            background:#6a0b36;
            color:white;
            padding:12px 20px;
            text-decoration:none;
            border-radius:5px;
        }

        .btn:hover{
            border:2px solid #6A0B36;
            color: #6A0B36;
        }
    </style>

</head>
<body>

<div class="sidebar">

    <h2>Blood on Click</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="profile.php">My Profile</a>

    <a href="search.php">Search Blood</a>

    <a href="donation_history.php">Donation History</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="profile-card">

        <h1>My Profile</h1>

        <div class="info">

            <span class="label">Name:</span>

            <?php echo $row['name']; ?>

        </div>

        <div class="info">

            <span class="label">Email:</span>

            <?php echo $row['email']; ?>

        </div>

        <div class="info">

            <span class="label">Phone:</span>

            <?php echo $row['phone']; ?>

        </div>

        <div class="info">

            <span class="label">City:</span>

            <?php echo $row['city']; ?>

        </div>

        <div class="info">

            <span class="label">Blood Group:</span>
            <br>

            <div class="blood-group">

                <?php echo $row['blood_group']; ?>

            </div>

        </div>

        <a href="edit_profile.php" class="btn">

            Edit Profile

        </a>

    </div>

</div>

</body>
</html>