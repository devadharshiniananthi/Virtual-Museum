<?php include("config.php"); ?>

<h2>User Enquiries</h2>

<table border="1">
<tr>
<th>Name</th>
<th>Email</th>
<th>Message</th>
</tr>

<?php
$data = $conn->query("SELECT * FROM enquiries");

while($row = $data->fetch_assoc()){
?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>
</tr>
<?php } ?>
</table>