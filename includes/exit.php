<?php
session_start();

$_SESSION = array();
session_destroy();
header('Location: http://admin-yaselda.by');
exit;
?>
