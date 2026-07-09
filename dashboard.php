<?php

session_start();
include "db.php";

if (!isset($_SESSION['donor_id'])) {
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
    <title>Dashboard</title>

    <style>
        
        
        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

        
        .cards {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            width: 250px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .card h2 {
            color: #6a0b30;
            margin-bottom: 10px;
        }

        .card p {
            color: #555;
            line-height: 28px;
        }

        .group {
            background: #6a0b30;
            color: white;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 22px;
            margin-top: 10px;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <h2>Blood on Click</h2>

        <a href="dashboard.php">Dashboard</a>

        <a href="search.php">Search Blood</a>

        <a href="profile.php">My Profile</a>

        <a href="donation_history.php">Donation History</a>

        <a href="logout.php">Logout</a>

    </div>

    <div class="main">

        <div class="top-box">

            <h1>
                Welcome,
                <?php echo $row['name']; ?>
            </h1>

        </div>

        <div class="cards">

            <div class="card">

                <h2>Blood Group</h2>

                <div class="group">
                    <?php echo $row['blood_group']; ?>
                </div>

            </div>

            <div class="card">

                <h2>City</h2>

                <p>
                    <?php echo $row['city']; ?>
                </p>

            </div>

            <div class="card">

                <h2>Contact</h2>

                <p>
                    <?php echo $row['phone']; ?>
                </p>

            </div>

            <div class="card">

                <h2>Email</h2>

                <p>
                    <?php echo $row['email']; ?>
                </p>

            </div>

        </div>

    </div>

</body>

</html>