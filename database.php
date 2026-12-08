<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
