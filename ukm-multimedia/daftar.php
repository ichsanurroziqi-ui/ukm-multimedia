<?php
include 'config/koneksi.php';

if(isset($_POST['submit'])){

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];
$divisi = $_POST['divisi'];
$alasan = $_POST['alasan'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file(
$tmp,
"assets/upload/".$foto
);

mysqli_query($conn,"
INSERT INTO anggota
(
nama,
nim,
jurusan,
email,
no_hp,
alamat,
divisi,
alasan,
foto
)

VALUES
(
'$nama',
'$nim',
'$jurusan',
'$email',
'$no_hp',
'$alamat',
'$divisi',
'$alasan',
'$foto'
)
");

echo "
<script>
alert('Pendaftaran berhasil');
window.location='index.php';
</script>
";

}
?>
<!DOCTYPE html>
<html>

<head>

<title>Pendaftaran UKM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="glass-card">

<h2 class="text-center mb-4">

Pendaftaran UKM Multimedia

</h2>

<form method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>NIM</label>

<input
type="text"
name="nim"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jurusan</label>

<input
type="text"
name="jurusan"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control">
</textarea>

</div>

<div class="mb-3">

<label>Divisi Pilihan</label>

<select
name="divisi"
class="form-select">

<option>Desain Grafis</option>
<option>Fotografi</option>
<option>Videografi</option>
<option>Content Creator</option>

</select>

</div>

<div class="mb-3">

<label>Alasan Bergabung</label>

<textarea
name="alasan"
class="form-control">
</textarea>

</div>

<div class="mb-3">

<label>Foto Diri</label>

<input
type="file"
name="foto"
class="form-control">

</div>

<button
type="submit"
name="submit"
class="btn btn-neon w-100">

Daftar Sekarang

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>