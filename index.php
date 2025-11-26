<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_users'])){
    header("Location: login.php");
}

$id_users = $_SESSION['id_users'];

// Hapus todo
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM todo WHERE id_todo='$id'");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>To Do List</h3>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Todo</a>
    <a href="logout.php" class="btn btn-danger mb-3 float-end">Logout</a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Title</th>
            <th>Description</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($koneksi, 
            "SELECT todo.*, category.category 
             FROM todo 
             JOIN category ON todo.id_category = category.id_category
             WHERE todo.id_users = '$id_users'"
        );

        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['title'] ?></td>
            <td><?= $d['description'] ?></td>
            <td><?= $d['category'] ?></td>
            <td><?= $d['status'] ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id_todo'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="index.php?delete=<?= $d['id_todo'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
