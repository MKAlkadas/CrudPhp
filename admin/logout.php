<?php
session_start();
session_destroy();
header("Location: /CrudPhp/admin/login.php");
exit;
?>
