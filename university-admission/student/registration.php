<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

?>

<!DOCTYPE html>
<html>
<head>

<title>Pendaftaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow-lg border-0 rounded-4 p-5">

<h2 class="mb-4">
Formulir Pendaftaran
</h2>

<form action="process_registration.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>NISN</label>

<input type="text"
name="nisn"
class="form-control">

</div>

<div class="mb-3">

<label>Asal Sekolah</label>

<input type="text"
name="school_origin"
class="form-control">

</div>

<div class="mb-3">

<label>Jurusan</label>

<input type="text"
name="major"
class="form-control">

</div>

<div class="mb-3">

<label>No HP</label>

<input type="text"
name="phone"
class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="address"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Upload Foto</label>

<input type="file"
name="photo"
class="form-control">

</div>

<button class="btn btn-primary w-100">

Simpan Data

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>