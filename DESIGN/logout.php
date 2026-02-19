<?php

session_start();
session_destroy();
header("Location: ../DESIGN/login.php");
exit;
?>
