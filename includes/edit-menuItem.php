<?php
include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
include_once dirname(__DIR__) . '/includes/functions.php';
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE);
    exit;}
$menu_id = isset($_POST['menu_id']) ? (int)$_POST['menu_id'] : 0;
$name = isset($_POST['name']) ? $_POST['name'] : '';
$link = isset($_POST['link']) ? $_POST['link'] : '';
$position = isset($_POST['position']) ? (int)$_POST['position'] : 0;
$visible = isset($_POST['visible']) ? (int)$_POST['visible'] : 1;
if ($menu_id > 0) {
    if (UpdateMenuItem($menu_id, $name, $link, $position, $visible)) {
        $_SESSION['success_message'] = 'Пункт меню успешно обновлен!';
    } else {
        $_SESSION['error_message'] = 'Ошибка при обновлении пункта меню!';
    }
} else {
    if (AddMenuItem($name, $link, $position, $visible)) {
        $_SESSION['success_message'] = 'Новый пункт меню успешно добавлен!';
    } else {
        $_SESSION['error_message'] = 'Ошибка при добавлении пункта меню!';}}
header('Location: ' . SITE_TEMPLATES . 'mainPage.php');
exit;
?>
