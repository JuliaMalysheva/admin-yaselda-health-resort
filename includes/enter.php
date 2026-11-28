<?php
include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
Global $DB;
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE);
    exit;
}
$login = isset($_POST['login']) ? trim($_POST['login']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
if (empty($login) || empty($password)) {
    $_SESSION['error'] = 'Пожалуйста, заполните все поля';
    header('Location: ' . SITE);
    exit;}
$login = mysqli_real_escape_string($DB, $login);
$SQL = "SELECT `admin_id`, `login`, `password` FROM `admin` WHERE `login` = '$login'";
$result = mysqli_query($DB, $SQL);
if (!$result) {
    $_SESSION['error'] = 'Ошибка базы данных';
    header('Location: ' . SITE);
    exit;}
if (mysqli_num_rows($result) !== 1) {
    $_SESSION['error'] = 'Неверный логин или пароль';
    header('Location: ' . SITE);
    exit;}
$admin = mysqli_fetch_assoc($result);
$hashedPassword = $admin['password'];
if (password_verify($password, $hashedPassword)) {
    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_login'] = $admin['login'];
    $_SESSION['admin_logged_in'] = true;
    header('Location: ' . SITE . '/templates/mainPage.php');
    exit;
} else {
    $_SESSION['error'] = 'Неверный логин или пароль';
    header('Location: ' . SITE);
    exit;}
?>
