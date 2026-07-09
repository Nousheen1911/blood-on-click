<?php

session_start();
include "db.php";

if(!isset($_SESSION['bloodbank_id'])){
    header("Location: bloodbank_login.php");
    exit;
}

if(isset($_GET['approve'])){

    $id = $_GET['approve'];

    mysqli_query($conn,

    "UPDATE blood_requests
     SET status='Approved'
     WHERE id='$id'");

    header("Location: bloodbank_requests.php");

}

if(isset($_GET['reject'])){

    $id = $_GET['reject'];

    mysqli_query($conn,

    "UPDATE blood_requests
     SET status='Rejected'
     WHERE id='$id'");

    header("Location: bloodbank_requests.php");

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
    <title>Blood Bank Requests</title>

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

       

        

        .approve-btn{
            background:green;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .reject-btn{
            background:red;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .approve-btn:hover,
        .reject-btn:hover{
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

    <h2>Blood Bank Panel</h2>

    <a href="bloodbank_dashboard.php">Dashboard</a>

    <a href="bloodbank_profile.php">My Profile</a>

    <a href="bloodbank_requests.php">Blood Requests</a>

    <a href="bloodbank_notifications.php">Notifications</a>

    <a href="bloodbank_logout.php">Logout</a>

</div>

<div class="main">

    <div class="table-box">

        <h1>Incoming Blood Requests</h1>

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
                       href="bloodbank_requests.php?approve=<?php echo $row['id']; ?>">

                        Approve

                    </a>

                    <a class="reject-btn"
                       href="bloodbank_requests.php?reject=<?php echo $row['id']; ?>">

                        Reject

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