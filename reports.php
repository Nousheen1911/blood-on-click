<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$total_donors = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM donors")
);

$total_bloodbanks = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM blood_banks")
);

$total_requests = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM blood_requests")
);

$total_assessments = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM assessments")
);

$total_stocks = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM blood_stocks")
);

$total_reports = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM medical_reports")
);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>System Reports</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

    
        .cards{
            display:flex;
            flex-wrap:wrap;
            gap:25px;
            justify-content:center;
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
            color:#6A0B30;
            font-size:42px;
            margin-bottom:10px;
        }

        .card p{
            font-size:20px;
            color:#444;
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

    <a href="assessment.php">Assessments</a>

    <a href="manage_requests.php">Blood Requests</a>

    <a href="notifications.php">Notifications</a>

    <a href="reports.php">Reports</a>

    <a href="logout_admin.php">Logout</a>

</div>

<div class="main">

    <h1>System Reports</h1>

    <div class="cards">

        <div class="card">

            <h2>

                <?php echo $total_donors; ?>

            </h2>

            <p>Total Donors</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $total_bloodbanks; ?>

            </h2>

            <p>Blood Banks</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $total_requests; ?>

            </h2>

            <p>Blood Requests</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $total_assessments; ?>

            </h2>

            <p>Assessments</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $total_stocks; ?>

            </h2>

            <p>Blood Stocks</p>

        </div>

        <div class="card">

            <h2>

                <?php echo $total_reports; ?>

            </h2>

            <p>Medical Reports</p>

        </div>

    </div>

</div>

</body>
</html>