<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE);
    exit;
}

include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
include_once dirname(__DIR__) . '/includes/functions.php';

$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($doctor_id > 0) {
    if (DeleteDoctor($doctor_id)) {
        $_SESSION['success_message'] = 'Карточка врача успешно удалена!';
    } else {
        $_SESSION['error_message'] = 'Ошибка при удалении врача!';
    }
}
header('Location: ' . SITE_TEMPLATES . 'mainPage.php?page=doctors');
exit;
?>
