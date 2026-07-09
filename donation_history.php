<?php

session_start();
include "db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: login.php");
    exit;
}

$donor_id = $_SESSION['donor_id'];

$query = "SELECT * FROM donation_history 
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
    <title>Donation History</title>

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

        .history-box{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#6A0B30;
            margin-bottom:30px;
        }

     
    
        .no-record{
            text-align:center;
            color:red;
            font-size:20px;
            margin-top:20px;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Blood on Click</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="profile.php">My Profile</a>

    <a href="edit_profile.php">Edit Profile</a>

    <a href="donation_history.php">Donation History</a>

    <a href="search.php">Search Blood</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="history-box">

        <h1>Donation History</h1>

<?php

if(mysqli_num_rows($result) > 0){

?>

        <table>

            <tr>

                <th>ID</th>
                <th>Donation Date</th>
                <th>Blood Group</th>
                <th>Hospital</th>
                <th>Status</th>

            </tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['donation_date']; ?>
                </td>

                <td>
                    <?php echo $row['blood_group']; ?>
                </td>

                <td>
                    <?php echo $row['hospital']; ?>
                </td>

                <td>
                    <?php echo $row['status']; ?>
                </td>

            </tr>

<?php

}

?>

        </table>

<?php

}else{

    echo "<div class='no-record'>No Donation History Found</div>";

}

?>

    </div>

</div>

</body>
</html>