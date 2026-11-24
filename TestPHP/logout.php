<?php
session_start();
session_unset();
session_destroy();
header("Location: /projecta_final/TestPHP/phptest.php");
exit;
?>
