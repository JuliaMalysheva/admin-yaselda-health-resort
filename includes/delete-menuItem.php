<?php
include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
include_once dirname(__DIR__) . '/includes/functions.php';
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE);
    exit;}
$menu_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($menu_id > 0) {
    if (DeleteMenuItem($menu_id)) {
        $_SESSION['success_message'] = 'Пункт меню успешно удален!';
    } else {
        $_SESSION['error_message'] = 'Ошибка при удалении пункта меню!';}}
header('Location: ' . SITE_TEMPLATES . 'mainPage.php');
exit;
?>
