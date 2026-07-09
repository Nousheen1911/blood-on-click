<?php

session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

if (isset($_POST['add_assessment'])) {

    $donor_name = $_POST['donor_name'];
    $blood_group = $_POST['blood_group'];
    $blood_pressure = $_POST['blood_pressure'];
    $hemoglobin = $_POST['hemoglobin'];
    $weight = $_POST['weight'];
    $status = $_POST['status'];

    $insert = "INSERT INTO assessments
    (donor_name, blood_group, blood_pressure,
     hemoglobin, weight, status)

    VALUES

    ('$donor_name', '$blood_group',
     '$blood_pressure', '$hemoglobin',
     '$weight', '$status')";

    $result = mysqli_query($conn, $insert);

    if ($result) {

        $message = "Assessment Added Successfully";
    } else {

        $message = "Failed To Add Assessment";
    }
}

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM assessments WHERE id='$id'"
    );

    header("Location: assessment.php");
}

$query = "SELECT * FROM assessments ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Assessment Management</title>



</head>

<body>
  
    <div class="sidebar">

        <h2>Admin Panel</h2>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="manage_donors.php">Manage Donors</a>

        <a href="edit_donor.php">Edit Donor</a>

        <a href="manage_blood_banks.php">Blood Banks</a>

        <a href="blood_stocks.php">Blood Stocks</a>

        <a href="assessment.php">Assessments</a>

        <a href="manage_messages.php">Contact Messages</a>

        <a href="manage_history.php">Donation History</a>

        <a href="logout_admin.php">Logout</a>

    </div>

    <div class="main">

        <div class="form-box">

            <h1>Add Donor Assessment</h1>

            <div class="message">

                <?php echo $message; ?>

            </div>

            <form method="POST">

                <input type="text"
                    name="donor_name"
                    placeholder="Enter Donor Name"
                    required>

                <select name="blood_group" required>

                    <option value="">
                        Select Blood Group
                    </option>

                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>

                </select>

                <input type="text"
                    name="blood_pressure"
                    placeholder="Enter Blood Pressure"
                    required>

                <input type="text"
                    name="hemoglobin"
                    placeholder="Enter Hemoglobin Level"
                    required>

                <input type="text"
                    name="weight"
                    placeholder="Enter Weight"
                    required>

                <select name="status" required>

                    <option value="">
                        Select Status
                    </option>

                    <option>Fit</option>

                    <option>Unfit</option>

                </select>

                <button type="submit"
                    name="add_assessment"
                    class="btn">

                    Add Assessment

                </button>

            </form>

        </div>

        <div class="table-box">

            <h1>Assessment Records</h1>

            <table>

                <tr>

                    <th>ID</th>
                    <th>Donor Name</th>
                    <th>Blood Group</th>
                    <th>Blood Pressure</th>
                    <th>Hemoglobin</th>
                    <th>Weight</th>
                    <th>Status</th>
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
                            <?php echo $row['donor_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['blood_group']; ?>
                        </td>

                        <td>
                            <?php echo $row['blood_pressure']; ?>
                        </td>

                        <td>
                            <?php echo $row['hemoglobin']; ?>
                        </td>

                        <td>
                            <?php echo $row['weight']; ?>
                        </td>

                        <td>
                            <?php echo $row['status']; ?>
                        </td>

                        <td>

                            <a class="delete-btn"
                                href="assessment.php?delete=<?php echo $row['id']; ?>">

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