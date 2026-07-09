<?php

session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$message = "";

if(isset($_POST['add_bank'])){

    $bank_name = $_POST['bank_name'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $blood_group = $_POST['blood_group'];

    $insert = "INSERT INTO blood_banks
    (bank_name, city, phone, email, blood_group)

    VALUES

    ('$bank_name', '$city', '$phone',
     '$email', '$blood_group')";

    $result = mysqli_query($conn, $insert);

    if($result){

        $message = "Blood Bank Added Successfully";

    }else{

        $message = "Failed To Add Blood Bank";

    }

}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM blood_banks WHERE id='$id'");

    header("Location: manage_blood_banks.php");

}

$query = "SELECT * FROM blood_banks ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Manage Blood Banks</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }


        .form-box{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            margin-bottom:30px;
        }

        .table-box{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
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

    <div class="form-box">

        <h1>Add Blood Bank</h1>

        <div class="message">

            <?php echo $message; ?>

        </div>

        <form method="POST">

            <input type="text"
                   name="bank_name"
                   placeholder="Enter Blood Bank Name"
                   required>

            <input type="text"
                   name="city"
                   placeholder="Enter City"
                   required>

            <input type="text"
                   name="phone"
                   placeholder="Enter Phone"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Enter Email"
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

            <button type="submit"
                    name="add_bank"
                    class="btn">

                Add Blood Bank

            </button>

        </form>

    </div>

    <div class="table-box">

        <h1>Manage Blood Banks</h1>

        <table>

            <tr>

                <th>ID</th>
                <th>Bank Name</th>
                <th>City</th>
                <th>Phone</th>
                <th>Email</th>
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
                    <?php echo $row['bank_name']; ?>
                </td>

                <td>
                    <?php echo $row['city']; ?>
                </td>

                <td>
                    <?php echo $row['phone']; ?>
                </td>

                <td>
                    <?php echo $row['email']; ?>
                </td>

                <td>
                    <?php echo $row['blood_group']; ?>
                </td>

                <td>

                    <a class="delete-btn"
                       href="manage_blood_banks.php?delete=<?php echo $row['id']; ?>">

                        Delete

                    </a>

                    <a href="edit_blood_bank.php?id=<?php echo $row['id']; ?>">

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