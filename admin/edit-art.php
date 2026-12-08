<?php include("config.php");

$id = $_GET['id'];

if ($_POST) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    $conn->query("UPDATE arts SET 
        title='$title',
        description='$desc',
        category='$category'
        WHERE id=$id");

    echo "Updated!";
}

$data = $conn->query("SELECT * FROM arts WHERE id=$id");
$row = $data->fetch_assoc();
?>

<h2>Edit Art</h2>

<form method="POST">
<input name="title" value="<?php echo $row['title']; ?>"><br><br>
<textarea name="description"><?php echo $row['description']; ?></textarea><br><br>

<select name="category">
<option value="ancient">Ancient</option>
<option value="modern">Modern</option>
<option value="sculpture">Sculpture</option>
</select><br><br>

<button>Update</button>
</form>