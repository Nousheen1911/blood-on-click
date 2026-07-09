<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Blood on Click</title>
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

    <div class="hero">

        <h1>Donate Blood, Save Lives</h1>

        <p style="color: #ffffff;">
            Connecting Donors, Recipients, and Blood Banks Instantly
        </p>

    </div>
    <div class="row services">
        <!-- cardone -->
        <div class="col-3">
            <div class="card" style="background-color: #e5c5ff;">

                <img src="images/Blood-Donor-Awareness-Month-scaled-1.jpg">

                <h2 style="font-family: Lato;font-size:20px; color: #6A0B36; font-weight: 600;">Blood Donors</h2>

                <p>
                    Find and connect with nearby blood donors quickly and easily.Help save lives by supporting patients in urgent need of blood.
                </p>

                <a href="search.php" class="btn">Search</a>

            </div>
        </div>

        <!-- card two -->
        <div class="col-3">
            <div class="card " style="background-color: #6a0b30; color:white;">

                <img src="images/bloodbank.jpg">

                <h2 style="font-family: Lato;font-size:20px; color: #f5f5f5; font-weight: 600;">Blood Banks</h2>

                <p>
                    Search trusted blood banks for safe and available blood supplies.
                    Get quick access to blood information during medical emergencies.
                </p>

                <a href="search.php" class="btn" style="background-color: #e5c5ff;color:#6A0B36">View</a>

            </div>
        </div>

        <!-- cardthree -->
        <div class="col-3">
            <div class="card"  style="background-color: #e5c5ff;">

                <img src="images/images (1).png">

                <h2 style="font-family: Lato;font-size:20px; color: #6A0B36; font-weight: 600;">Emergency Request</h2>

                <p>
                    Send emergency blood requests instantly to reach donors faster.
                    Receive timely support when every second matters.
                </p>

                <a href="register.php" class="btn">Request</a>

            </div>
        </div>
    </div>



</body>

</html>