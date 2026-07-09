<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM donors WHERE id='$id'");

    header("Location: manage_donors.php");

}

$query = "SELECT * FROM donors ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Manage Donors</title>

   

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

        <h1>Manage Donors</h1>

        <table>

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Blood Group</th>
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
                    <?php echo $row['email']; ?>
                </td>

                <td>
                    <?php echo $row['phone']; ?>
                </td>

                <td>
                    <?php echo $row['city']; ?>
                </td>

                <td>
                    <?php echo $row['blood_group']; ?>
                </td>

                <td>

                    <a class="delete-btn"
                       href="manage_donors.php?delete=<?php echo $row['id']; ?>">

                        Delete

                    </a>

                    <a href="edit_donor.php?id=<?php echo $row['id']; ?>">
                    Edit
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