<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>

    <!-- ✅ Auto redirect after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=register.php">

    <style>
        body {
            margin: 0;
            height: 100vh;
            background: url('assets/images/logout-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        h1 {
            color: gold;
            font-size: 42px;
            text-align: center;
            text-shadow: 2px 2px 10px black;
        }
    </style>
</head>
<body>

<h1>You Logged Out Successfully ✅</h1>

</body>
</html>