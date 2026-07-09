<?php

session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$donor_id = $_SESSION['user_id'];

$query = "SELECT * FROM medical_reports
          WHERE donor_id='$donor_id'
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
    <title>Medical Reports</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

      
        .container{
            width:85%;
            margin:auto;
            margin-top:40px;
        }

        h1{
            text-align:center;
            color:#e60073;
            margin-bottom:30px;
        }

        .report-box{
            background:white;
            padding:25px;
            border-radius:10px;
            margin-bottom:25px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            border-left:6px solid #6A0B36;
        }

        .report-box h2{
            margin:0;
            color:#6A0B36;
            margin-bottom:15px;
        }

        .info{
            color:#444;
            line-height:30px;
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

<div class="navbar">

    <a href="dashboard.php">Dashboard</a>

    <a href="profile.php">Profile</a>

    <a href="donation_history.php">Donation History</a>

    <a href="medical_reports.php">Medical Reports</a>

    <a href="logout.php">Logout</a>

</div>

<div class="container">

    <h1>My Medical Reports</h1>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

    <div class="report-box">

        <h2>

            <?php echo $row['report_title']; ?>

        </h2>

        <div class="info">

            <strong>Report Details:</strong>

            <?php echo $row['report_details']; ?>

            <br><br>

            <strong>Report Date:</strong>

            <?php echo $row['report_date']; ?>

        </div>

    </div>

<?php

}

}else{

    echo "<div class='no-data'>
          No Medical Reports Found
          </div>";

}

?>

</div>

</body>
</html>