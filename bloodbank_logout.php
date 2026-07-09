<?php

session_start();

unset($_SESSION['bloodbank_id']);

unset($_SESSION['bloodbank_name']);

header("Location: bloodbank_login.php");

?>