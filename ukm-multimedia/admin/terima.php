<?php

include 'auth.php';
include '../config/koneksi.php';

$id=$_GET['id'];

mysqli_query(
$conn,
"UPDATE anggota
SET status='Diterima'
WHERE id='$id'"
);

header("Location:anggota.php");