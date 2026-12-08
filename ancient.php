<?php
require_once "config.php";
checkLogin();

// Get all arts in Ancient Hall
$sql = "SELECT * FROM arts WHERE category_id=1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ancient Hall</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: url('assets/images/hero-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: gold;
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h1 {
            margin-top: 20px;
            font-size: 48px;
            text-shadow: 2px 2px 5px black;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px; /* space between cards */
            margin: 30px auto;
            max-width: 1200px;
        }

        .gallery-item {
            background: rgba(0,0,0,0.7);
            border: 2px solid gold;
            border-radius: 10px;
            overflow: hidden;
            width: 220px;          /* fixed width for all cards */
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .gallery-item img {
            width: 100%;
            height: 200px;          /* fixed height for uniform cards */
            object-fit: cover;       /* crop image to fit */
        }

        .gallery-item p {
            padding: 10px 5px;
            font-weight: bold;
            text-align: center;
        }

        a.back-btn {
            display: inline-block;
            margin: 20px auto;
            padding: 12px 25px;
            color: black;
            background: gold;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        a.back-btn:hover {
            background: darkgoldenrod;
            color: white;
        }
    </style>
</head>
<body>
    <h1>🏺 Ancient Hall</h1>
    <div class="gallery">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="gallery-item">
                <img src="assets/images/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                <p><?php echo $row['title']; ?></p>
            </div>
        <?php endwhile; ?>
    </div>
    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</body>
</html>