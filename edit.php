<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM todo WHERE id_todo='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    mysqli_query($koneksi, 
        "UPDATE todo SET 
            title='$title',
            description='$description',
            update_at=NOW(),
            status='$status',
            id_category='$category'
         WHERE id_todo='$id'"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Todo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>Edit Todo</h3>

    <form method="POST">
        <label>Title</label>
        <input type="text" name="title" class="form-control mb-2" value="<?= $d['title'] ?>" required>

        <label>Description</label>
        <textarea name="description" class="form-control mb-2" required><?= $d['description'] ?></textarea>

        <label>Kategori</label>
        <select name="category" class="form-control mb-2">
            <?php
            $cat = mysqli_query($koneksi, "SELECT * FROM category");
            while($c = mysqli_fetch_array($cat)){
                $sel = ($c['id_category'] == $d['id_category']) ? "selected" : "";
                echo "<option value='".$c['id_category']."' $sel>".$c['category']."</option>";
            }
            ?>
        </select>

        <label>Status</label>
        <select name="status" class="form-control mb-2">
            <option value="pending" <?= $d['status']=="pending"?"selected":"" ?>>Pending</option>
            <option value="done" <?= $d['status']=="done"?"selected":"" ?>>Done</option>
        </select>

        <button class="btn btn-warning" name="update">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
