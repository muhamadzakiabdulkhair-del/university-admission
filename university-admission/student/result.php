<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$user_id = $_SESSION['id'];

$applicant = mysqli_fetch_assoc(

mysqli_query($conn,"
SELECT * FROM applicants
WHERE user_id='$user_id'
")

);

?>

<!DOCTYPE html>
<html>
<head>

<title>Hasil Seleksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow-lg border-0 rounded-4 p-5 text-center">

<h2 class="mb-4">
HASIL SELEKSI
</h2>
<?php if($applicant): ?>
<hr>

<h4 class="mb-4">

NISN :
<?= $applicant['nisn'] ?>

</h4>

<h4 class="mb-4">

Jurusan :
<?= $applicant['major'] ?>

</h4>

<?php if($applicant['status'] == 'passed'): ?>

<div class="alert alert-success">

<h2>
SELAMAT ANDA LULUS
</h2>

<p>
Silahkan melakukan pembayaran registrasi
</p>

</div>

<?php elseif($applicant['status'] == 'failed'): ?>

<div class="alert alert-danger">

<h2>
MAAF ANDA BELUM LULUS
</h2>

<p>
Tetap semangat dan jangan menyerah
</p>

</div>

<?php else: ?>

<div class="alert alert-warning">

<h2>
MASIH DALAM PROSES
</h2>

<p>
Silahkan tunggu pengumuman admin
</p>

</div>

<?php endif; ?>
<?php else: ?>

<div class="alert alert-warning">

Anda belum mengisi formulir pendaftaran.

</div>

<?php endif; ?>

</div>

</div>

</div>

</div>

</body>
</html>