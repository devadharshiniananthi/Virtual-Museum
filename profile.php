<?php
require_once "config.php";
checkLogin(); // Ensure user is logged in

// Fetch user info safely
$userId = $_SESSION['user'] ?? null;
$user = null;

if ($userId) {
    $sql = "SELECT * FROM users WHERE id = $userId";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile - Virtual Museum</title>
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
            background: url('assets/images/profile-hero.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            color: gold;
        }

        /* Profile card */
        .profile-card {
            background: rgba(0,0,0,0.75);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            width: 350px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        h2 {
            margin-bottom: 25px;
            font-size: 32px;
            text-shadow: 2px 2px 5px black;
        }

        p {
            font-size: 18px;
            margin: 12px 0;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: gold;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background: darkgoldenrod;
            color: white;
        }
    </style>
</head>
<body>

<div class="profile-card">
    <h2>User Profile</h2>

    <?php if ($user): ?>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <?php else: ?>
        <p>User information not found.</p>
    <?php endif; ?>

    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</body>
</html>