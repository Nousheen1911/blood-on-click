<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM donation_history WHERE id='$id'");

    header("Location: manage_history.php");

}

$query = "SELECT donation_history.*, donors.name
          FROM donation_history
          INNER JOIN donors
          ON donation_history.donor_id = donors.id
          ORDER BY donation_history.id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
 <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Manage Donation History</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

    
        .table-box{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#e60073;
            margin-bottom:30px;
        }

        table{
            width:100%;
            border-collapse:collapse;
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

    <a href="manage_messages.php">Contact Messages</a>

    <a href="manage_history.php">Donation History</a>

    <a href="logout_admin.php">Logout</a>

</div>

<div class="main">

    <div class="table-box">

        <h1>Donation History Records</h1>

        <table>

            <tr>

                <th>ID</th>
                <th>Donor Name</th>
                <th>Date</th>
                <th>Blood Group</th>
                <th>Hospital</th>
                <th>Status</th>
                <th>Action</th>

            </tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['name']; ?>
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

                <td>

                    <a class="delete-btn"
                       href="manage_history.php?delete=<?php echo $row['id']; ?>">

                        Delete

                    </a>

                </td>

            </tr>

<?php

}

?>

        </table>

    </div>

</div>

</body>
</html>