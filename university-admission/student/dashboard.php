<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id'
");

$user = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="bg-light">

<div class="container-fluid">

<div class="row">

<!-- SIDEBAR -->

<div class="col-md-2 bg-dark text-white p-4"
style="min-height:100vh;">

<h3 class="mb-4">
STUDENT PANEL
</h3>

<a href="dashboard.php"
class="btn btn-outline-light w-100 mb-2">

Dashboard

</a>

<a href="registration.php"
class="btn btn-outline-light w-100 mb-2">

Formulir Pendaftaran

</a>

<a href="upload_documents.php"
class="btn btn-outline-light w-100 mb-2">

Upload Dokumen

</a>

<a href="exam_card.php"
class="btn btn-outline-light w-100 mb-2">

Kartu Ujian

</a>

<a href="payment.php"
class="btn btn-outline-light w-100 mb-2">

Pembayaran

</a>

<a href="../auth/logout.php"
class="btn btn-danger w-100">

Logout

</a>

</div>

<!-- CONTENT -->

<div class="col-md-10 p-4">

<h2 class="mb-4">


Selamat Datang,
<?= $user['fullname'] ?>

</h2>
<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">

Pendaftaran berhasil disimpan.

</div>

<?php endif; ?>

<!-- CARD -->

<div class="row">

<div class="col-md-4">

<div class="card shadow-lg border-0 rounded-4 p-4">

<div class="d-flex justify-content-between">

<div>

<h5>Total Status</h5>

<h2>Aktif</h2>

</div>

<i class="fa fa-user-graduate fa-3x text-primary"></i>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-lg border-0 rounded-4 p-4">

<div class="d-flex justify-content-between">

<div>

<h5>Pendaftaran</h5>

<h2>Pending</h2>

</div>

<i class="fa fa-file fa-3x text-warning"></i>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-lg border-0 rounded-4 p-4">

<div class="d-flex justify-content-between">

<div>

<h5>Dokumen</h5>

<h2>Belum Upload</h2>

</div>

<i class="fa fa-upload fa-3x text-success"></i>

</div>

</div>

</div>

</div>

<!-- INFORMASI -->

<div class="card shadow-lg border-0 rounded-4 p-5 mt-4">

<h3 class="mb-3">
Informasi PMB
</h3>

<p>

Selamat datang di sistem penerimaan
mahasiswa baru.

Silahkan melengkapi formulir
pendaftaran dan upload dokumen.

</p>

<a href="registration.php"
class="btn btn-primary">

Isi Formulir Sekarang

</a>

<a href="../auth/logout.php"
class="btn btn-danger mt-3">

Logout

</a>
</div>

</div>

</div>

</div>

</body>
</html>