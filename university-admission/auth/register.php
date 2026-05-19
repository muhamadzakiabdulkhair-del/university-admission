<?php
require_once '../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h3 class="mb-4 text-center">
Register Mahasiswa
</h3>

<form action="process_register.php"
method="POST">

<div class="mb-3">
<label>Nama Lengkap</label>

<input type="text"
name="fullname"
class="form-control">
</div>

<div class="mb-3">
<label>Email</label>

<input type="email"
name="email"
class="form-control">
</div>

<div class="mb-3">
<label>Password</label>

<input type="password"
name="password"
class="form-control">
</div>

<button class="btn btn-primary w-100">
Daftar
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>