<?php
require_once '../includes/auth_check.php';

require_once '../config/database.php';

$total_users = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM applicants
")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">
<link rel="stylesheet"
href="/university-admission/assets/css/style.css">

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-3 col-lg-2 p-0">
<?php include '../includes/sidebar.php'; ?>
</div>

<div class="col-md-9 col-lg-10 p-4">

<h2 class="mb-4">
Dashboard Admin
</h2>

<a href="applicants.php"
class="btn btn-dark mb-4">

Lihat Data Pendaftar

</a>

<div class="row">

<div class="col-md-3">

<div class="card p-4">

<h5>Total Pendaftar</h5>

<h1>
<?= $total_users ?>
</h1>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>