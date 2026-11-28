<?php
include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
include_once dirname(__DIR__) . '/includes/functions.php';
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE);
    exit;}
$page_link = isset($_POST['page_link']) ? $_POST['page_link'] : '';
$page_text = isset($_POST['page_text']) ? $_POST['page_text'] : '';
if (UpdatePageText($page_link, $page_text)) {
    $redirect_page = '';
    if ($page_link == '/') {
        $redirect_page = 'home';
    } elseif ($page_link == '/about/') {
        $redirect_page = 'about';
    } elseif ($page_link == '/contacts/') {
        $redirect_page = 'contacts';
    }
    $_SESSION['success_message'] = 'Текст успешно сохранен!';
    header('Location: ' . SITE_TEMPLATES . 'mainPage.php?page=' . $redirect_page);
} else {
    $_SESSION['error_message'] = 'Ошибка при сохранении текста!';
    header('Location: ' . SITE_TEMPLATES . 'mainPage.php?error=1');}
exit;
?>