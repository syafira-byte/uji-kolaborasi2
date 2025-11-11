<?php
session_start();
include ('config.php');
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi,"SELECT * FROM tb_user WHERE username='$username' AND password='$password'");
if(mysqli_num_rows($query)==1){
    $user = mysqli_fetch_assoc($query);
    $_SESSION['username'] = $user['username'];
    $_SESSION['login'] = true;
    header('Location:../app/index.php');
}
else if($username == '' || $password == ''){
    header('Location:../index.php?error=2');
}
else{
    header('Location:../index.php?error=1');
}
?>
