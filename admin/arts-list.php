<?php include("config.php"); ?>

<h2>All Arts</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Title</th>
<th>Image</th>
<th>Category</th>
<th>Action</th>
</tr>

<?php
$data = $conn->query("SELECT * FROM arts");

while($row = $data->fetch_assoc()){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><img src="../images/<?php echo $row['image']; ?>" width="100"></td>
<td><?php echo $row['category']; ?></td>
<td>
<a href="edit-art.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete-art.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>