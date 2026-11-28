<?php
function Get_Template($file){
    return file_get_contents(PATH_TEMPLATE . $file);
}
function Menu(){
    global $DB;
    $str = '';
    $template = Get_Template('menu.tpl');
    $marker = array('{ID}', '{NAME}', '{LINK}', '{TEXT}', '{POSITION}', '{VISIBLE}');
    $SQL = 'SELECT `menu_id`, `menu_name`, `menu_link`, `menu_text`, `position`, `visible` FROM `menu` WHERE `visible` = 1 ORDER BY `position`';
    $date = mysqli_query($DB, $SQL);
    $count = mysqli_num_rows($date);
    for($i=0; $i<$count; $i++){
        $inf = mysqli_fetch_array($date, MYSQLI_NUM);
        $str .= str_replace($marker, $inf, $template);}
    return $str;
}
function My_Parse_URL($url){
    global $DB;
    $SQL = "SELECT * FROM `pages` WHERE visible = 1 AND `page_link`= '". mysqli_real_escape_string($DB, $url) ."'";
    $data = mysqli_query($DB, $SQL);
    $count = mysqli_num_rows($data);
    if($count == 1){
        $inf = mysqli_fetch_array($data, MYSQLI_ASSOC);
        $inf['error'] = 0;}
    else{
        $inf['error'] = '404';}
    return $inf;
}
function GetMenuTable(){
    global $DB;
    $template = Get_Template('menu_tableRow.tpl');
    $markers = array('{ID}', '{NAME}', '{LINK}', '{POSITION}', '{VISIBLE}');
    $SQL = "SELECT `menu_id`, `menu_name`, `menu_link`, `position`, `visible` FROM `menu` ORDER BY `position`";
    $result = mysqli_query($DB, $SQL);
    $html = '';
    while($row = mysqli_fetch_assoc($result)){
        $row_data = array(
            $row['menu_id'],
            htmlspecialchars($row['menu_name']),
            htmlspecialchars($row['menu_link']),
            $row['position'],
            $row['visible'] ? 'Виден' : 'Скрыт'
        );
        $html .= str_replace($markers, $row_data, $template);}
    return $html;
}
function GetPageText($page_link){
    global $DB;
    $page_link = mysqli_real_escape_string($DB, $page_link);
    $SQL = "SELECT `page_text` FROM `pages` WHERE `page_link` = '$page_link' AND `visible` = 1";
    $result = mysqli_query($DB, $SQL);
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        return $row['page_text'];}
    return '';
}
function UpdatePageText($page_link, $page_text){
    global $DB;
    $page_link = mysqli_real_escape_string($DB, $page_link);
    $page_text = mysqli_real_escape_string($DB, $page_text);
    $SQL = "UPDATE `pages` SET `page_text` = '$page_text' WHERE `page_link` = '$page_link'";
    return mysqli_query($DB, $SQL);
}
function GetMenuItem($menu_id){
    global $DB;
    $menu_id = (int)$menu_id;
    $SQL = "SELECT `menu_id`, `menu_name`, `menu_link`, `position`, `visible` FROM `menu` WHERE `menu_id` = $menu_id";
    $result = mysqli_query($DB, $SQL);
    if(mysqli_num_rows($result) == 1){
        return mysqli_fetch_assoc($result);}
    return null;
}
function UpdateMenuItem($menu_id, $name, $link, $position, $visible){
    global $DB;
    $menu_id = (int)$menu_id;
    $name = mysqli_real_escape_string($DB, $name);
    $link = mysqli_real_escape_string($DB, $link);
    $position = (int)$position;
    $visible = (int)$visible;
    $SQL = "UPDATE `menu` SET `menu_name` = '$name', `menu_link` = '$link', `position` = $position, `visible` = $visible 
            WHERE `menu_id` = $menu_id";
    return mysqli_query($DB, $SQL);
}
function AddMenuItem($name, $link, $position, $visible){
    global $DB;
    $name = mysqli_real_escape_string($DB, $name);
    $link = mysqli_real_escape_string($DB, $link);
    $position = (int)$position;
    $visible = (int)$visible;
    $SQL = "INSERT INTO `menu` (`menu_name`, `menu_link`, `position`, `visible`) 
            VALUES ('$name', '$link', $position, $visible)";
    return mysqli_query($DB, $SQL);
}
function DeleteMenuItem($menu_id){
    global $DB;
    $menu_id = (int)$menu_id;
    $SQL = "DELETE FROM `menu` WHERE `menu_id` = $menu_id";
    return mysqli_query($DB, $SQL);
}
function GetDoctorsCards() {
    global $DB;
    $SQL = "SELECT `doctor_id`, `fio`, `specialization`, `position`, `visible`, `image` FROM `doctors` ORDER BY `position`";
    $result = mysqli_query($DB, $SQL);
    $template = Get_Template('doctor_card.tpl');
    $markers = array('{DOCTOR_ID}', '{DOCTOR_FIO}', '{DOCTOR_SPEC}', '{DOCTOR_POSITION}', '{DOCTOR_VISIBLE}', '{DOCTOR_IMAGE}', '{SITE}');
    $html = '';
    while($row = mysqli_fetch_assoc($result)) {
        $row_data = array(
            $row['doctor_id'],
            htmlspecialchars($row['fio']),
            htmlspecialchars($row['specialization']),
            $row['position'],
            $row['visible'] ? 'Виден' : 'Скрыт',
            $row['image'] ? $row['image'] : 'default.jpg',
            SITE);
        $html .= str_replace($markers, $row_data, $template);}
    return $html;
}
function GetDoctor($doctor_id) {
    global $DB;
    $doctor_id = (int)$doctor_id;
    $SQL = "SELECT * FROM `doctors` WHERE `doctor_id` = $doctor_id";
    $result = mysqli_query($DB, $SQL);
    if(mysqli_num_rows($result) == 1) {
        return mysqli_fetch_assoc($result);}
    return null;
}
function UpdateDoctor($doctor_id, $fio, $specialization, $position, $visible, $image = null){
    global $DB;
    $doctor_id = (int)$doctor_id;
    $fio = mysqli_real_escape_string($DB, $fio);
    $specialization = mysqli_real_escape_string($DB, $specialization);
    $position = (int)$position;
    $visible = (int)$visible;
    if ($image !== null) {
        $image = mysqli_real_escape_string($DB, $image);
        $SQL = "UPDATE `doctors` SET `fio` = '$fio', `specialization` = '$specialization', `position` = $position, `visible` = $visible,`image` = '$image'
                WHERE `doctor_id` = $doctor_id";
    } else {
        $SQL = "UPDATE `doctors` SET `fio` = '$fio', `specialization` = '$specialization', `position` = $position, `visible` = $visible
                WHERE `doctor_id` = $doctor_id";}
    return mysqli_query($DB, $SQL);
}
function AddDoctor($fio, $specialization, $position, $visible, $image) {
    global $DB;
    $fio = mysqli_real_escape_string($DB, $fio);
    $specialization = mysqli_real_escape_string($DB, $specialization);
    $position = (int)$position;
    $visible = (int)$visible;
    $image = mysqli_real_escape_string($DB, $image);
    $SQL = "INSERT INTO `doctors` (`fio`, `specialization`, `position`, `visible`, `image`) 
            VALUES ('$fio', '$specialization', $position, $visible, '$image')";
    return mysqli_query($DB, $SQL);
}
function DeleteDoctor($doctor_id) {
    global $DB;
    $doctor_id = (int)$doctor_id;
    $SQL = "SELECT `image` FROM `doctors` WHERE `doctor_id` = $doctor_id";
    $result = mysqli_query($DB, $SQL);
    if ($row = mysqli_fetch_assoc($result)) {
        $image_file = PATH_TEMPLATE . '../sanat-images/doctors/' . $row['image'];
        if (file_exists($image_file) && is_file($image_file)) {
            unlink($image_file);}}
    $SQL = "DELETE FROM `doctors` WHERE `doctor_id` = $doctor_id";
    return mysqli_query($DB, $SQL);
}
?>