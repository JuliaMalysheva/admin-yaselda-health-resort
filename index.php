<?php
include('config.php');
include('connect.php');
include(PATH_INCLUDE .'functions.php');

$url_site = $_SERVER['REQUEST_URI'];
$URL = parse_url($url_site);
$url_site = $URL['path'];
$url_site .= (substr($url_site, -1) == '/') ? '' : '/';

$page_info = My_Parse_URL($url_site);

if($page_info['error'] == 404){
    echo 'error';
    exit;
}

$page = Get_Template('index.html');

echo $page;
?>