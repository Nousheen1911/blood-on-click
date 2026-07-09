<?php

session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$donors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM donors"));

$messages = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM contact_messages"));

$history = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM donation_history"));

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Lato;
            background: #f2f2f2;
        }

        .card {
            border-top: 5px solid #6A0B30;
            background: white;
            width: 250px;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
        }


        /* .card{
            background:white;
            width:250px;
            padding:30px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        } */

        .card h2 {
            color: #e60073;
            font-size: 40px;
            margin-bottom: 10px;
        }

        .card p {
            color: #444;
            font-size: 20px;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <h2>Admin Panel</h2>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="manage_donors.php">Manage Donors</a>

        <a href="manage_blood_banks.php">Blood Banks</a>

        <a href="blood_stocks.php">Blood Stocks</a>

        <a href="manage_requests.php">Blood Requests</a>

        <a href="assessment.php">Assessments</a>

        <a href="manage_messages.php">Contact Messages</a>

        <a href="manage_history.php">Donation History</a>

        <a href="notifications.php">Notifications</a>

        <a href="reports.php">Reports</a>

        <a href="logout_admin.php">Logout</a>

    </div>

    <div class="main">

        <div class="top-box">

            <h1>
                Welcome Admin
            </h1>

        </div>

        <div class="cards">

            <div class="card">

                <h2>
                    <?php echo $donors; ?>
                </h2>

                <p>Total Donors</p>

            </div>

            <div class="card">

                <h2>
                    <?php echo $messages; ?>
                </h2>

                <p>Contact Messages</p>

            </div>

            <div class="card">

                <h2>
                    <?php echo $history; ?>
                </h2>

                <p>Donation Records</p>

            </div>

        </div>

    </div>

</body>

</html>