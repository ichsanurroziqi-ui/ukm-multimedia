<?php

include 'auth.php';
include '../config/koneksi.php';

$total =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM anggota"
)
);

?>

<!DOCTYPE html>

<html>

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h1 class="mb-4">

Dashboard Admin

</h1>

<div class="row">

<div class="col-md-4">

<div class="glass-card">

<h2><?= $total ?></h2>

<p>Total Anggota</p>

</div>

</div>

<div class="col-md-4">

<div class="glass-card">

<h2>24</h2>

<p>Portfolio</p>

</div>

</div>

<div class="col-md-4">

<div class="glass-card">

<h2>5</h2>

<p>Pengumuman</p>

</div>

</div>

</div>

</div>

</body>

</html>