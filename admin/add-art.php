<?php include("config.php");

if ($_POST) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../images/".$image);

    $conn->query("INSERT INTO arts(title,description,image,category)
                  VALUES('$title','$desc','$image','$category')");

    echo "Art Added!";
}
?>

<h2>Add Art</h2>

<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title"><br><br>
<textarea name="description" placeholder="Description"></textarea><br><br>

<select name="category">
<option value="ancient">Ancient</option>
<option value="modern">Modern</option>
<option value="sculpture">Sculpture</option>
</select><br><br>

<input type="file" name="image"><br><br>
<button>Add</button>
</form>