<?php
require_once "config.php";
checkLogin();

$success = "";
$error = "";
$replyMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    // ✅ Auto Reply
    $replyMessage = "Hello $name, thank you for contacting the Virtual Museum. We have received your enquiry and will get back to you soon.";

    $sql = "INSERT INTO enquiry (name, email, message, reply) 
            VALUES ('$name', '$email', '$message', '$replyMessage')";

    if ($conn->query($sql)) {
        $success = "Message sent successfully!";
    } else {
        $error = "Error sending message!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Enquiry</title>

<style>
body {
    margin: 0;
    height: 100vh;

    /* ✅ Background Image */
    background: url('assets/images/enquiry-bg.jpg') no-repeat center center fixed;
    background-size: cover;

    font-family: Arial, sans-serif;
    color: gold;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: rgba(0,0,0,0.8);
    padding: 30px;
    border-radius: 10px;
    width: 350px;
    text-align: center;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: none;
}

button {
    padding: 10px 20px;
    background: gold;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: darkgoldenrod;
    color: white;
}

.success { color: lightgreen; }
.error { color: red; }

.reply {
    margin-top: 15px;
    color: lightgreen;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">
    <h2>Enquiry Form</h2>

    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <textarea name="message" placeholder="Enter Message" required></textarea>

        <button type="submit">Send</button>
    </form>

    <!-- ✅ Show Auto Reply -->
    <?php if($success): ?>
        <div class="reply">
            <?php echo $replyMessage; ?>
        </div>
    <?php endif; ?>

    <br>
    <a href="dashboard.php" style="color:gold;"> Back to Dashboard</a>
</div>

</body>
</html>