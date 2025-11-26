<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include "koneksi.php";
    
    if(isset($_POST['regist'])){
        $usn = $_POST['usn'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];

        $query = mysqli_query($koneksi, "INSERT INTO users(username, email, password) VALUES('$usn', '$email', md5('$pass'))");

        if($query){
            header("location:login.php?register=berhasil");
        }else{
            header("location:register.php?register=gagal");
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
    <h2>REGISTER</h2>
    <form action="" method="post">
        <label for="">Username : </label>
        <input type="text" name="usn" id="usn" placeholder="Silahkan Masukan Username"><br><br>

        <label for="">Email : </label>
        <input type="text" name="email" id="email" placeholder="Silahkan Masukan Email"><br><br>

        <label for="">Password : </label>
        <input type="password" name="pass" id="pass" placeholder="Silahkan Masukan Password"><br><br>

        <input type="submit" value="REGISTER" name="regist">
    </form>
</body>
</html>