<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    session_start();
    include "koneksi.php";

    if(isset($_POST['login'])){
        $usn = $_POST['usn'];
        $pass = md5($_POST['pass']);

        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$usn' AND password='$pass'");

        if(mysqli_num_rows($query) == 1){
            $data = mysqli_fetch_assoc($query);
            $_SESSION['id_users'] = $data['id_users'];
            header("location:index.php?login=berhasil");
            exit();
        }
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>LOGIN</h2>
    <form action="" method="post">
        <label for="usn">Username : </label>
        <input type="text" name="usn" id="usn" placeholder="Silahkan Masukan Username"><br><br>

        <label for="pass">Password : </label>
        <input type="password" name="pass" id="pass" placeholder="Silahkan Masukan Password"><br><br>

        <input type="submit" value="LOGIN" name="login">
    </form>

</body>
</html>