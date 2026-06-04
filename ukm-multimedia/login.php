<?php
session_start();

include 'config/koneksi.php';

if(isset($_POST['login'])){

$username=$_POST['username'];

$password=md5($_POST['password']);

$data=mysqli_query(
$conn,
"SELECT * FROM admin
WHERE username='$username'
AND password='$password'"
);

if(mysqli_num_rows($data)>0){

$_SESSION['admin']=true;

header("Location:admin/dashboard.php");

}else{

echo "Login gagal";

}

}
?>
<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
class="form-control mb-3">

<input
type="password"
name="password"
placeholder="Password"
class="form-control mb-3">

<button
name="login"
class="btn btn-neon">

Login

</button>

</form>