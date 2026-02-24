<?php
$user = $_GET['name'];
$pass = $_GET['password'];

if ($user == "admin" && $pass == "12345") {
    echo "Привет, дорогой администратор!!!";
} else {
    echo "Неверный логин или пароль, проверь пожалуйста!!!";
}
?>
