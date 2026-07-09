<?php

session_start();
include "db.php";

if (!isset($_SESSION['bloodbank_id'])) {
    header("Location: bloodbank_login.php");
    exit;
}

$id = $_SESSION['bloodbank_id'];

$message = "";

if (isset($_POST['update'])) {

    $bank_name = $_POST['bank_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];

    $update = "UPDATE bloodbank_users SET

    bank_name='$bank_name',
    email='$email',
    phone='$phone',
    city='$city'

    WHERE id='$id'";

    $result = mysqli_query($conn, $update);

    if ($result) {

        $message = "Profile Updated Successfully";
    } else {

        $message = "Failed To Update Profile";
    }
}

$query = "SELECT * FROM bloodbank_users
          WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Blood Bank Profile</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f2f2f2;
        }





        .form-box {
            background: white;
            width: 500px;
            margin: auto;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #6A0B30;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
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

        <div class="form-box">

            <h1>Blood Bank Profile</h1>

            <div class="message">

                <?php echo $message; ?>

            </div>

            <form method="POST">

                <input type="text"
                    name="bank_name"
                    value="<?php echo $row['bank_name']; ?>"
                    required>

                <input type="email"
                    name="email"
                    value="<?php echo $row['email']; ?>"
                    required>

                <input type="text"
                    name="phone"
                    value="<?php echo $row['phone']; ?>"
                    required>

                <input type="text"
                    name="city"
                    value="<?php echo $row['city']; ?>"
                    required>

                <button type="submit"
                    name="update"
                    class="btn">

                    Update Profile

                </button>

            </form>

        </div>

    </div>

</body>

</html>