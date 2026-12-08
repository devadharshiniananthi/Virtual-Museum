<?php
require_once "config.php";
checkLogin();

$searchQuery = "";
$results = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchQuery = $conn->real_escape_string($_POST['search']);
    $sql = "SELECT * FROM arts WHERE title LIKE '%$searchQuery%' OR description LIKE '%$searchQuery%'";
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        $results = $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Art - Virtual Museum</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Hero background like index page */
        body, html {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: url('assets/images/hero-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: gold;
        }

        h2 { text-align: center; margin-bottom: 20px; }

        form { text-align: center; margin-bottom: 30px; }
        input[type="text"] { 
            padding: 10px; 
            width: 300px; 
            border-radius: 5px; 
            border: none; 
        }
        button { 
            padding: 10px 20px; 
            background: gold; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-weight: bold;
        }
        button:hover { background: darkgoldenrod; color: white; }

        .gallery { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
        .art-card { background: rgba(0,0,0,0.7); padding: 10px; border-radius: 10px; width: 250px; text-align: center; }
        .art-card img { width: 100%; border-radius: 5px; }

        .back { text-align: center; margin-top: 20px; }
        .back a { color: gold; text-decoration: none; font-weight: bold; }
        .back a:hover { color: white; }
    </style>
</head>
<body>

<h2>Search Art</h2>

<form method="POST">
    <input type="text" name="search" placeholder="Enter art title or description" value="<?php echo htmlspecialchars($searchQuery); ?>" required>
    <button type="submit">Search</button>
</form>

<div class="gallery">
    <?php if (!empty($results)): ?>
        <?php foreach($results as $art): ?>
            <div class="art-card">
                <img src="assets/images/<?php echo $art['image']; ?>" alt="<?php echo $art['title']; ?>">
                <h3><?php echo $art['title']; ?></h3>
                <p><?php echo $art['description']; ?></p>
            </div>
        <?php endforeach; ?>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p style="text-align:center;">No art found for "<?php echo htmlspecialchars($searchQuery); ?>"</p>
    <?php endif; ?>
</div>

<div class="back">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</body>
</html>