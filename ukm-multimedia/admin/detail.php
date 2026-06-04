<?php

include 'auth.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
$conn,
"SELECT * FROM anggota
WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

?>
<div class="container py-5">

<div class="glass-card">

<img
src="../assets/upload/<?= $row['foto'] ?>"
width="200">

<hr>

<h3><?= $row['nama'] ?></h3>

<p>NIM : <?= $row['nim'] ?></p>

<p>Jurusan : <?= $row['jurusan'] ?></p>

<p>Email : <?= $row['email'] ?></p>

<p>No HP : <?= $row['no_hp'] ?></p>

<p>Alamat : <?= $row['alamat'] ?></p>

<p>Divisi : <?= $row['divisi'] ?></p>

<p>Alasan :</p>

<p><?= $row['alasan'] ?></p>

</div>

</div>