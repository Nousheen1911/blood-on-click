<?php

include "db.php";

$message = "";

if (isset($_POST['send_request'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $blood_group = $_POST['blood_group'];
    $city = $_POST['city'];
    $hospital = $_POST['hospital'];
    $urgency = $_POST['urgency'];

    $insert = "INSERT INTO blood_requests

    (name, phone, blood_group,
    city, hospital, urgency, status)

    VALUES

    ('$name', '$phone', '$blood_group',
    '$city', '$hospital', '$urgency',
    'Pending')";

    $result = mysqli_query($conn, $insert);

    if ($result) {

        $message = "Blood Request Sent Successfully";
    } else {

        $message = "Failed To Send Request";
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Request Blood</title>

    <style>
       
       

        .container {
            width: 450px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h1 {
            font-family: lato;
            font-size: 32px;
            font-weight: 800;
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
            border: 1px solid #e5c5ff;
            border-radius: 5px;
            font-size: 16px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #6A0B36;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
        }

        
        .message {
            text-align: center;
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="navbar justify-content-center">

        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="search.php">Search Blood</a>
        <a href="request_blood.php">Request Blood</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="admin_login.php">Admin Login</a>
        <a href="bloodbank_login.php">BloodBank Login</a>
        <a href="contact.php">Contact</a>

    </div>

    <div class="container">

        <h1>Emergency Blood Request</h1>

        <div class="message">

            <?php echo $message; ?>

        </div>

        <form method="POST">

            <input type="text"
                name="name"
                placeholder="Enter Your Name"
                required>

            <input type="text"
                name="phone"
                placeholder="Enter Phone Number"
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
                name="city"
                placeholder="Enter City"
                required>

            <input type="text"
                name="hospital"
                placeholder="Enter Hospital Name"
                required>

            <select name="urgency" required>

                <option value="">
                    Select Urgency
                </option>

                <option>Low</option>

                <option>Medium</option>

                <option>High</option>

                <option>Emergency</option>

            </select>

            <button type="submit"
                name="send_request"
                class="btn">

                Send Request

            </button>

        </form>

    </div>

</body>

</html>