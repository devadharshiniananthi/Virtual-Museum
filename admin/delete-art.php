<?php include("config.php");

$id = $_GET['id'];
$conn->query("DELETE FROM arts WHERE id=$id");

header("Location: arts-list.php");
?>