<?php

$username = $_POST['username'];
$password = $_POST['password'];

if ($username == 'rayeda' && $password == 'rara') {
    header('location: home.php');
} else {
    echo "<script>
    alert ('Gagal Login! coba lagi');
    window.location= 'index.php';
    </script>";
}
