<?php
require_once "config.php";
checkLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VR Tour</title>
    <script src="https://aframe.io/releases/1.4.0/aframe.min.js"></script>
    <style>
        body { margin: 0; overflow: hidden; }
        a-scene { width: 100%; height: 100vh; }

        .hall-buttons {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
        }
        .hall-buttons button {
            padding: 10px 20px;
            margin: 5px;
            background: gold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: black;
            font-weight: bold;
        }
        .hall-buttons button:hover { 
            background: darkgoldenrod; 
            color: white; 
        }

        /* ✅ Gold Back to Dashboard button */
        .back-dashboard {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            background: gold;
            padding: 10px 20px;
            border-radius: 10px;
            color: black;
            text-decoration: none;
            font-weight: bold;
        }
        .back-dashboard:hover {
            background: darkgoldenrod;
            color: white;
        }
    </style>
</head>
<body>

<div class="hall-buttons">
    <button onclick="changeHall('ancient360.jpg')">Ancient Hall</button>
    <button onclick="changeHall('modern360.jpg')">Modern Hall</button>
    <button onclick="changeHall('sculpture360.jpg')">Sculpture Hall</button>
</div>

<a-scene embedded>
    <!-- 360 Sky -->
    <a-sky id="hall-sky" src="assets/360/ancient360.jpg" rotation="0 -90 0"></a-sky>

    <!-- Camera -->
    <a-entity camera look-controls wasd-controls position="0 1.6 0"></a-entity>
</a-scene>

<!-- ✅ Back to Dashboard -->
<a href="dashboard.php" class="back-dashboard"> Back to Dashboard</a>

<script>
function changeHall(image) {
    document.getElementById('hall-sky').setAttribute('src', 'assets/360/' + image);
}
</script>

</body>
</html>