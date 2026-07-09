<?php

include "db.php";

$message = "";

if (isset($_POST['register'])) {

    $bank_name = $_POST['bank_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $password = $_POST['password'];

    $check = mysqli_query(
        $conn,

        "SELECT * FROM bloodbank_users
     WHERE email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {

        $message = "Blood Bank Already Exists";
    } else {

        $insert = "INSERT INTO bloodbank_users

        (bank_name, email, phone, city, password)

        VALUES

        ('$bank_name', '$email',
         '$phone', '$city', '$password')";

        $result = mysqli_query($conn, $insert);

        if ($result) {

            $message = "Blood Bank Registered Successfully";
        } else {

            $message = "Failed To Register";
        }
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
    <title>Blood Bank Register</title>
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

        <h1 class="loginHead">Blood Bank Registration</h1>

        <div class="message">

            <?php echo $message; ?>

        </div>

        <form method="POST">

            <input type="text"
                name="bank_name"
                placeholder="Enter Blood Bank Name"
                required>

            <input type="email"
                name="email"
                placeholder="Enter Email"
                required>

            <input type="text"
                name="phone"
                placeholder="Enter Phone Number"
                required>

            <input type="text"
                name="city"
                placeholder="Enter City"
                required>

            <input type="password"
                name="password"
                placeholder="Enter Password"
                required>

            <button type="submit"
                name="register"
                class="btn-login">

                Register

            </button>

        </form>

        <div class="login-link">

            Already Registered?

            <a href="bloodbank_login.php">

                Login Here

            </a>

        </div>

    </div>

</body>

</html>