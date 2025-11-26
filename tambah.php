<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_users'])){
    header("Location: login.php");
}

$id_users = $_SESSION['id_users'];

if(isset($_POST['simpan'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    mysqli_query($koneksi, 
        "INSERT INTO todo (title, description, created_at, update_at, status, id_category, id_users)
         VALUES ('$title', '$description', NOW(), NOW(), 'pending', '$category', '$id_users')"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Todo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<div class="container mt-5">
    <h3>Tambah Todo</h3>

    <form method="POST">
        <label>Title</label>
        <input type="text" class="form-control mb-2" name="title" required>

        <label>Description</label>
        <textarea class="form-control mb-2" name="description" required></textarea>

        <label>Kategori</label>
        <select name="category" class="form-control mb-2">
            <?php
            $cat = mysqli_query($koneksi, "SELECT * FROM category");
            while($c = mysqli_fetch_array($cat)){
                echo "<option value='".$c['id_category']."'>".$c['category']."</option>";
            }
            ?>
        </select>

        <button class="btn btn-success" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
