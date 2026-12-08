<?php
// Start session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Virtual Museum</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Full-screen hero background */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
        }

        body {
            background: url('assets/images/hero-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: gold;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        h1 {
            font-size: 60px;
            text-shadow: 2px 2px 5px black;
            margin-bottom: 20px;
        }

        p {
            font-size: 24px;
            text-shadow: 1px 1px 3px black;
            margin-bottom: 40px;
        }

        .btn {
            background: gold;
            color: black;
            padding: 15px 30px;
            margin: 10px;
            font-size: 18px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background: darkgoldenrod;
            color: white;
        }

        .gallery-links {
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <h1>welcome to Virtual Museum</h1>
    <p>Explore Ancient, Modern & Sculpture Arts</p>

    <div>
        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn">Register</a>
    </div>

    <div class="gallery-links">
        <a href="ancient.php" class="btn">Ancient Hall</a>
        <a href="modern.php" class="btn">Modern Hall</a>
        <a href="sculpture.php" class="btn">Sculpture Hall</a>
        
    </div>
</body>
</html>