<?php

session_start();

$_SESSION['nama'] = 'admin';

header("Location: dashboard.php");

?>