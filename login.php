<?php
session_start();
// Ambil data daro from 
$username = $_POST['username'];
$password = $_POST['password'];
// Data login contoh (nanti bisa dari database)
// $user_benar = "admin";
// $pass_benar = "12345";
// validasi 
if (($username == "admin" && $password == "12345")) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    echo "<script>
    alert('Username/Email atau password salah!');
    window.location='index.php';
    </script>";
}
?>  