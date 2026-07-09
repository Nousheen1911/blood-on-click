<?php

session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

if (isset($_POST['add_stock'])) {

    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $bank_name = $_POST['bank_name'];

    $insert = "INSERT INTO blood_stocks
    (blood_group, units, bank_name)

    VALUES

    ('$blood_group', '$units', '$bank_name')";

    $result = mysqli_query($conn, $insert);

    if ($result) {

        $message = "Blood Stock Added Successfully";
    } else {

        $message = "Failed To Add Stock";
    }
}

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM blood_stocks WHERE id='$id'"
    );

    header("Location: blood_stocks.php");
}

$query = "SELECT * FROM blood_stocks ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Blood Stocks</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f2f2f2;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #6A0B36;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 30px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            font-size: 18px;
        }

        .sidebar a:hover {
            background: white;
            color: #6A0B36;
        }

        .main {
            margin-left: 250px;
            padding: 40px;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }

        .table-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #6A0B36;
            margin-bottom: 25px;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

       
       
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #6A0B36;
            color: white;
            padding: 15px;
        }

        table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            color: #444;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .delete-btn {
            background: red;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete-btn:hover {
            background: black;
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

        <a href="manage_messages.php">Contact Messages</a>

        <a href="manage_history.php">Donation History</a>

        <a href="logout_admin.php">Logout</a>

    </div>

    <div class="main">

        <div class="form-box">

            <h1>Add Blood Stock</h1>

            <div class="message">

                <?php echo $message; ?>

            </div>

            <form method="POST">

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

                <input type="number"
                    name="units"
                    placeholder="Enter Blood Units"
                    required>

                <input type="text"
                    name="bank_name"
                    placeholder="Enter Blood Bank Name"
                    required>

                <button type="submit"
                    name="add_stock"
                    class="btn" style="width: 100%;">

                    Add Stock

                </button>

            </form>

        </div>

        <div class="table-box">

            <h1>Available Blood Stocks</h1>

            <table>

                <tr>

                    <th>ID</th>
                    <th>Blood Group</th>
                    <th>Units</th>
                    <th>Blood Bank</th>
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
                            <?php echo $row['blood_group']; ?>
                        </td>

                        <td>
                            <?php echo $row['units']; ?>
                        </td>

                        <td>
                            <?php echo $row['bank_name']; ?>
                        </td>

                        <td>

                            <a class="delete-btn"
                                href="blood_stocks.php?delete=<?php echo $row['id']; ?>">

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