<?php
include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
include_once dirname(__DIR__) . '/includes/functions.php';

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE);
    exit;
}


$success_message = '';
$error_message = '';

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

$edit_page = isset($_GET['page']) ? $_GET['page'] : '';
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
$add_new = isset($_GET['add']) ? $_GET['add'] : '';

$menuTableHTML = GetMenuTable();
$doctorsCardsHTML = GetDoctorsCards();
$page = Get_Template('mainPage.tpl');

$menu_display = 'flex';
$page_display = 'none';
$page_name = '';
$page_text = '';
$page_link = '';

// Данные для редактирования меню
$menu_edit_display = 'none';
$task_name = '';
$menu_id = 0;
$menu_name = '';
$menu_link = '';
$menu_position = '';
$menu_visible = 1;


$doctors_display = 'none';
$doctor_edit_display = 'none';
$doctor_task_name = '';
$doctor_id = 0;
$doctor_fio = '';
$doctor_specialization = '';
$doctor_position = '';
$doctor_visible = 1;
$edit_doctor = isset($_GET['edit_doctor']) ? (int)$_GET['edit_doctor'] : 0;
$add_doctor = isset($_GET['add_doctor']) ? $_GET['add_doctor'] : '';

// Обработка параметров для редактирования меню
if ($edit_id > 0) {
    $menu_edit_display = 'flex';
    $menu_display = 'none';
    $task_name = 'Редактирование';
    $menu_item = GetMenuItem($edit_id);
    if ($menu_item) {
        $menu_id = $menu_item['menu_id'];
        $menu_name = $menu_item['menu_name'];
        $menu_link = $menu_item['menu_link'];
        $menu_position = $menu_item['position'];
        $menu_visible = $menu_item['visible'];
    }
} elseif ($add_new == 'menu') {
    $menu_edit_display = 'flex';
    $menu_display = 'none';
    $task_name = 'Добавление';
}

if ($edit_page == 'home') {
    $menu_display = 'none';
    $page_display = 'flex';
    $page_name = 'ГЛАВНАЯ';
    $page_link = '/';
    $page_text = GetPageText('/');
} elseif ($edit_page == 'about') {
    $menu_display = 'none';
    $page_display = 'flex';
    $page_name = 'О САНАТОРИИ';
    $page_link = '/about/';
    $page_text = GetPageText('/about/');
} elseif ($edit_page == 'contacts') {
    $menu_display = 'none';
    $page_display = 'flex';
    $page_name = 'КОНТАКТЫ';
    $page_link = '/contacts/';
    $page_text = GetPageText('/contacts/');
} elseif ($edit_page == 'doctors') {
    $menu_display = 'none';
    $doctors_display = 'flex';
    $page_display = 'none';
    $page_name = 'ВРАЧИ';
}

if ($edit_doctor > 0) {
    $menu_display = 'none';
    $doctor_edit_display = 'flex';
    $doctor_task_name = 'Редактирование';
    $doctor_item = GetDoctor($edit_doctor);
    if ($doctor_item) {
        $doctor_id = $doctor_item['doctor_id'];
        $doctor_fio = $doctor_item['fio'];
        $doctor_specialization = $doctor_item['specialization'];
        $doctor_position = $doctor_item['position'];
        $doctor_visible = $doctor_item['visible'];
    }
} elseif ($add_doctor == 'doctor') {
    $menu_display = 'none';
    $doctor_edit_display = 'flex';
    $doctor_task_name = 'Добавление';
}

$doctor_photo_preview = '';
if ($edit_doctor > 0 && $doctor_item && !empty($doctor_item['image'])) {
    $doctor_photo_preview = '<img src="' . SITE . '/sanat-images/doctors/' . htmlspecialchars($doctor_item['image']) . '" style="width: 70px; height: 70px; object-fit: cover;">';
}

$success_script = '';
$error_script = '';

if (!empty($success_message)) {
    $success_script = "alert('" . addslashes($success_message) . "');";
}
if (!empty($error_message)) {
    $error_script = "alert('" . addslashes($error_message) . "');";
}

// Заменяем метки
$page = str_replace('{MENU_TABLE}', $menuTableHTML, $page);
$page = str_replace('{MENU_DISPLAY}', $menu_display, $page);
$page = str_replace('{PAGE_DISPLAY}', $page_display, $page);
$page = str_replace('{PAGE_NAME}', $page_name, $page);
$page = str_replace('{PAGE_TEXT}', htmlspecialchars($page_text), $page);
$page = str_replace('{PAGE_LINK}', $page_link, $page);
$page = str_replace('{SUCCESS_SCRIPT}', $success_script, $page);
$page = str_replace('{ERROR_SCRIPT}', $error_script, $page);

// Метки для формы редактирования меню
$page = str_replace('{MENU_EDIT_DISPLAY}', $menu_edit_display, $page);
$page = str_replace('{TASK_NAME}', $task_name, $page);
$page = str_replace('{MENU_ID}', $menu_id, $page);
$page = str_replace('{MENU_NAME}', htmlspecialchars($menu_name), $page);
$page = str_replace('{MENU_LINK}', htmlspecialchars($menu_link), $page);
$page = str_replace('{MENU_POSITION}', $menu_position, $page);
$page = str_replace('{MENU_VISIBLE}', $menu_visible, $page);

$page = str_replace('{DOCTORS_CARDS}', $doctorsCardsHTML, $page);
$page = str_replace('{DOCTORS_DISPLAY}', $doctors_display, $page);
$page = str_replace('{DOCTOR_EDIT_DISPLAY}', $doctor_edit_display, $page);
$page = str_replace('{DOCTOR_TASK_NAME}', $doctor_task_name, $page);
$page = str_replace('{DOCTOR_ID}', $doctor_id, $page);
$page = str_replace('{DOCTOR_FIO}', htmlspecialchars($doctor_fio), $page);
$page = str_replace('{DOCTOR_SPEC}', htmlspecialchars($doctor_specialization), $page);
$page = str_replace('{DOCTOR_POSITION}', $doctor_position, $page);
$page = str_replace('{DOCTOR_VISIBLE}', $doctor_visible, $page);
$page = str_replace('{DOCTOR_PHOTO_PREVIEW}', $doctor_photo_preview, $page);

// Для выпадающего списка видимости
$selected_visible = '';
$selected_hidden = '';
if ($menu_visible == 1) {
    $selected_visible = 'selected';
} else {
    $selected_hidden = 'selected';
}
$page = str_replace('{SELECTED_VISIBLE}', $selected_visible, $page);
$page = str_replace('{SELECTED_HIDDEN}', $selected_hidden, $page);

$page = str_replace('{SITE}', SITE, $page);
echo $page;
?>