<?php

session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM contact_messages WHERE id='$id'"
    );

    header("Location: manage_messages.php");
}

$query = "SELECT * FROM contact_messages ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Manage Messages</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f2f2f2;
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

            <h1>Contact Messages</h1>

            <table>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Action</th>

                </tr>

                <?php

                while ($row = mysqli_fetch_assoc($result)) {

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
                            <?php echo $row['subject']; ?>
                        </td>

                        <td>
                            <?php echo $row['message']; ?>
                        </td>

                        <td>

                            <a class="delete-btn"
                                href="manage_messages.php?delete=<?php echo $row['id']; ?>">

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