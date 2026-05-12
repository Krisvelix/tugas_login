<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "database_login"
);

if (!$conn) {
    die("Koneksi gagal");
}

?>