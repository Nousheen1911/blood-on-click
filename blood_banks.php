<?php

include "db.php";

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
    <title>Blood Banks</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f2f2f2;
        }


        .container {
            width: 85%;
            margin: auto;
            margin-top: 40px;
        }

       
        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
        }

        .card {
            background: white;
            width: 300px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .card h2 {
            color: #6A0B36;
            margin-bottom: 15px;
            
        }

        .info {
            color: #444;
            line-height: 30px;
            font-size: 17px;
        }

        .group {
            background: #6A0B36;
            color: white;
            padding: 8px 15px;
            border-radius: 50px;
            display: inline-block;
            margin-top: 10px;
        }

        .no-data {
            text-align: center;
            color: red;
            font-size: 22px;
            margin-top: 40px;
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

        <h2 style="font-size: 22px;
            text-align: center;margin-bottom:30px">Available Blood Banks</h2>

        <div class="cards">

            <?php

            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {

            ?>

                    <div class="card">

                        <h2>
                            <?php echo $row['bank_name']; ?>
                        </h2>

                        <div class="info">

                            📍 City:
                            <?php echo $row['city']; ?>

                            <br>

                            📞 Contact:
                            <?php echo $row['phone']; ?>

                            <br>

                            ✉ Email:
                            <?php echo $row['email']; ?>

                            <br>

                            <div class="group">

                                Blood Available:
                                <?php echo $row['blood_group']; ?>

                            </div>

                        </div>

                    </div>

            <?php

                }
            } else {

                echo "<div class='no-data'>No Blood Banks Found</div>";
            }

            ?>

        </div>

    </div>

</body>

</html>