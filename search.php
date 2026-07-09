<?php include "db.php"; ?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Search Blood</title>

    <style>
      


        .container {
            width: 85%;
            margin: auto;
            margin-top: 40px;
        }

       
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            margin-bottom: 40px;
        }

        select {
            width: 300px;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }

        
        .cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }

        .card {
            background: white;
            width: 280px;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .group {
            background: #6A0B36;
            color: white;
            display: inline-block;
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #333;
        }

        .card p {
            color: #555;
            line-height: 28px;
        }

        .not-found {
            text-align: center;
            color: red;
            font-size: 22px;
            margin-top: 30px;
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

        <h1 style="text-align: center;font-weight: 900px; margin-bottom:30px;">Search Blood Donors</h1>

        <div class="search-box">

            <form method="GET">

                <select name="blood_group" required>

                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>

                </select>

                <button class="btn" type="submit" style="padding: 10px 25px;">
                    Search
                </button>

            </form>

        </div>

        <div class="cards">

            <?php

            if (isset($_GET['blood_group'])) {

                $blood = $_GET['blood_group'];

                $query = "SELECT * FROM donors WHERE blood_group='$blood'";

                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

            ?>

                        <div class="card">

                            <div class="group">
                                <?php echo $row['blood_group']; ?>
                            </div>

                            <h2>
                                <?php echo $row['name']; ?>
                            </h2>

                            <p>

                                📍 <?php echo $row['city']; ?>
                                <br><br>

                                📞 <?php echo $row['phone']; ?>
                                <br><br>

                                ✉ <?php echo $row['email']; ?>

                            </p>

                        </div>

            <?php

                    }
                } else {

                    echo "<div class='not-found'>No Donors Found</div>";
                }
            }

            ?>

        </div>

    </div>

</body>

</html>