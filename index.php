<?php
$user = $_GET['name'];
$pass = $_GET['password'];

if ($user == "admin" && $pass == "12345") {
    echo "Привет, админ!";
} else {
    echo "Неверный логин или пароль";
}
?>
