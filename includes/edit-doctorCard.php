<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE);
    exit;
}

include_once dirname(__DIR__) . '/config.php';
include_once dirname(__DIR__) . '/connect.php';
include_once dirname(__DIR__) . '/includes/functions.php';

$doctor_id = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;
$fio = isset($_POST['fio']) ? $_POST['fio'] : '';
$specialization = isset($_POST['specialization']) ? $_POST['specialization'] : '';
$position = isset($_POST['position']) ? (int)$_POST['position'] : 0;
$visible = isset($_POST['visible']) ? (int)$_POST['visible'] : 1;
$delete_image = isset($_POST['delete_image']) ? (int)$_POST['delete_image'] : 0;

$image_name = null;
$old_doctor = null;

if ($doctor_id > 0) {
    $old_doctor = GetDoctor($doctor_id);
}

if ($delete_image == 1 && $old_doctor && !empty($old_doctor['image'])) {
    $old_image_path = dirname(__DIR__) . '/sanat-images/doctors/' . $old_doctor['image'];
    if (file_exists($old_image_path)) {
        unlink($old_image_path);
    }
    $image_name = '';
}

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && $_FILES['image']['size'] > 0) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    $file_type = $_FILES['image']['type'];

    if (in_array($file_type, $allowed_types)) {
        if ($_FILES['image']['size'] <= 5 * 1024 * 1024) {
            $original_name = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            $original_name = preg_replace('/[^a-zA-Zа-яА-Я0-9_-]/u', '_', $original_name);
            $original_name = str_replace(' ', '_', $original_name);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = $original_name . '.' . $ext;
            $upload_path = PATH_SITE_IMAGES . $image_name;
            $second_upload_path = PATH_ADMIN_IMAGES . $image_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                copy($upload_path, $second_upload_path);
            } else {
                $image_name = null;
                $_SESSION['error_message'] = 'Ошибка при загрузке файла!';
            }
        } else {
            $_SESSION['error_message'] = 'Размер файла не должен превышать 5 МБ!';
        }
    } else {
        $_SESSION['error_message'] = 'Неподдерживаемый формат файла! Разрешены: JPG, PNG, WEBP';
    }
}

if ($doctor_id > 0) {
    if (UpdateDoctor($doctor_id, $fio, $specialization, $position, $visible, $image_name)) {
        $_SESSION['success_message'] = 'Карточка врача успешно обновлена!';
    } else {
        $_SESSION['error_message'] = 'Ошибка при обновлении карточки врача!';
    }
} else {
    if ($image_name) {
        if (AddDoctor($fio, $specialization, $position, $visible, $image_name)) {
            $_SESSION['success_message'] = 'Карточка врача успешно добавлена!';
        } else {
            $_SESSION['error_message'] = 'Ошибка при добавлении карточки врача!';
        }
    } else {
        $_SESSION['error_message'] = 'Необходимо загрузить фото врача!';
    }
}

header('Location: ' . SITE_TEMPLATES . 'mainPage.php?page=doctors');
exit;
?>