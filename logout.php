<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: /projectgraduationNew/login.php");
exit;