<?php

include 'auth.php';
include '../config/koneksi.php';

$data = mysqli_query(
$conn,
"SELECT * FROM anggota ORDER BY id DESC"
);

?>
<!DOCTYPE html>
<html>

<head>

<title>Data Anggota</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h2 class="mb-4">

Data Anggota UKM

</h2>

<table
id="myTable"
class="table table-dark table-striped">

<thead>

<tr>

<th>No</th>
<th>Foto</th>
<th>Nama</th>
<th>NIM</th>
<th>Divisi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>
<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td>

<img
src="../assets/upload/<?= $row['foto'] ?>"
width="60"
height="60"
style="
object-fit:cover;
border-radius:50%;
">

</td>

<td><?= $row['nama'] ?></td>

<td><?= $row['nim'] ?></td>

<td><?= $row['divisi'] ?></td>

<td>

<?php

if($row['status']=="Pending"){

echo "<span class='badge bg-warning'>Pending</span>";

}

elseif($row['status']=="Diterima"){

echo "<span class='badge bg-success'>Diterima</span>";

}

else{

echo "<span class='badge bg-danger'>Ditolak</span>";

}

?>

</td>

<td>

<a
href="detail.php?id=<?= $row['id'] ?>"
class="btn btn-info btn-sm">

Detail

</a>

<a
href="terima.php?id=<?= $row['id'] ?>"
class="btn btn-success btn-sm">

Terima

</a>

<a
href="tolak.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm">

Tolak

</a>

</td>

</tr>

<?php } ?>
</tbody>
</table>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>

new DataTable('#myTable');

</script>

</body>
</html>
