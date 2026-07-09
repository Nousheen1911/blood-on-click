<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(isset($_GET['approve'])){

    $id = $_GET['approve'];

    mysqli_query($conn,

    "UPDATE blood_requests
     SET status='Approved'
     WHERE id='$id'");

    header("Location: manage_requests.php");

}

if(isset($_GET['reject'])){

    $id = $_GET['reject'];

    mysqli_query($conn,

    "UPDATE blood_requests
     SET status='Rejected'
     WHERE id='$id'");

    header("Location: manage_requests.php");

}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,

    "DELETE FROM blood_requests
     WHERE id='$id'");

    header("Location: manage_requests.php");

}

$query = "SELECT * FROM blood_requests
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
    <title>Manage Requests</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

        .approve-btn{
            background:green;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .reject-btn{
            background:orange;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .delete-btn{
            background:red;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .approve-btn:hover,
        .reject-btn:hover,
        .delete-btn:hover{
            background:black;
        }

        .pending{
            color:orange;
            font-weight:bold;
        }

        .approved{
            color:green;
            font-weight:bold;
        }

        .rejected{
            color:red;
            font-weight:bold;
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

    <a href="manage_messages.php">Contact Messages</a>

    <a href="logout_admin.php">Logout</a>

</div>

<div class="main">

    <div class="table-box">

        <h1>Manage Blood Requests</h1>

        <table>

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Blood Group</th>
                <th>City</th>
                <th>Hospital</th>
                <th>Urgency</th>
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
                    <?php echo $row['phone']; ?>
                </td>

                <td>
                    <?php echo $row['blood_group']; ?>
                </td>

                <td>
                    <?php echo $row['city']; ?>
                </td>

                <td>
                    <?php echo $row['hospital']; ?>
                </td>

                <td>
                    <?php echo $row['urgency']; ?>
                </td>

                <td>

<?php

if($row['status'] == 'Pending'){

    echo "<span class='pending'>Pending</span>";

}elseif($row['status'] == 'Approved'){

    echo "<span class='approved'>Approved</span>";

}else{

    echo "<span class='rejected'>Rejected</span>";

}

?>

                </td>

                <td>

                    <a class="approve-btn"
                       href="manage_requests.php?approve=<?php echo $row['id']; ?>">

                        Approve

                    </a>

                    <a class="reject-btn"
                       href="manage_requests.php?reject=<?php echo $row['id']; ?>">

                        Reject

                    </a>

                    <a class="delete-btn"
                       href="manage_requests.php?delete=<?php echo $row['id']; ?>">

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