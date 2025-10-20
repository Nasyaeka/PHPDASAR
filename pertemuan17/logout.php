<?php  

session_start();
$_SESSION = [];
session_unset();
session_destroy();

setrawcookie('id', '', time() - 3600);
setrawcookie('key', '', time() - 3600);

header("Location: login.php");
exit;
?>