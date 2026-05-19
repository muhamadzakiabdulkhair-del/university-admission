<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$data = mysqli_fetch_assoc(

mysqli_query($conn,"
SELECT * FROM ospek
ORDER BY id DESC
LIMIT 1
")

);

?>

<!DOCTYPE html>
<html>
<head>

<title>Informasi OSPEK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow-lg border-0 rounded-4 p-5">

<div class="text-center mb-4">

<h2>
INFORMASI OSPEK
</h2>

<p>
Penerimaan Mahasiswa Baru
</p>

</div>

<hr>

<h4 class="mb-3">

<?= $data['title'] ?>

</h4>

<p>

<b>Tanggal :</b>
<?= $data['ospek_date'] ?>

</p>

<p>

<b>Jam :</b>
<?= $data['ospek_time'] ?>

</p>

<p>

<b>Lokasi :</b>
<?= $data['location'] ?>

</p>

<p>

<b>Deskripsi :</b>

<br>

<?= $data['description'] ?>

</p>

<div class="alert alert-success mt-4">

Selamat, anda telah resmi menjadi
mahasiswa baru.

</div>

</div>

</div>

</div>

</div>

</body>
</html>