<?php
require_once "config.php";
checkLogin(); // Ensure user is logged in

// Fetch user's name from database using the stored ID
$user_id = $_SESSION['user'];
$sql = "SELECT name FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $user_name = $row['name'];
} else {
    $user_name = "Guest";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Virtual Museum</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body, html {
            margin: 0; padding: 0; height: 100%;
            font-family: Arial, sans-serif;
            background: url('assets/images/hero-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: gold;
            text-align: center;
        }

        h2 {
            margin-top: 30px;
            font-size: 50px;
            text-shadow: 2px 2px 5px black;
        }

        .dashboard-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
        }

        .dashboard-links a {
            padding: 15px 25px;
            font-size: 18px;
            text-decoration: none;
            border-radius: 5px;
            background: gold;
            color: black;
            transition: 0.3s;
        }

        .dashboard-links a:hover {
            background: darkgoldenrod;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Show correct user name -->
    <h2>🏛️ Welcome, <?php echo htmlspecialchars($user_name); ?></h2>

    <div class="dashboard-links">
        <a href="ancient.php">Ancient Hall</a>
        <a href="modern.php">Modern Hall</a>
        <a href="sculpture.php">Sculpture Hall</a>
        <a href="vr-tour.php">VR Tour</a>
        <a href="search.php">Search Art</a>
        <a href="profile.php">Profile</a>
        <a href="enquiry.php">Enquiry</a>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>