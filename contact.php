<?php

include "db.php";

$message = "";

if (isset($_POST['send'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg = $_POST['message'];

    $query = "INSERT INTO contact_messages(name,email,subject,message)
              VALUES('$name','$email','$subject','$msg')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        $message = "Message Sent Successfully";
    } else {
        $message = "Failed To Send Message";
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
    <title>Contact Us</title>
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

        <h1 class="loginHead">Contact Us</h1>

        <div class="message-contact">
            <?php echo $message; ?>
        </div>

        <form method="POST">

            <input type="text"
                name="name"
                placeholder="Enter Name"
                required>

            <input type="email"
                name="email"
                placeholder="Enter Email"
                required>

            <input type="text"
                name="subject"
                placeholder="Enter Subject"
                required>

            <textarea
                name="message"
                placeholder="Enter Message"
                required></textarea>

            <button type="submit"
                name="send"
                class="btn-login">

                Send Message

            </button>

        </form>

        <div class="info">

            📍 Pakistan <br>

            📞 +92 300 1234567 <br>

            ✉ bloodonclick@gmail.com

        </div>

    </div>

</body>

</html>