<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$data = mysqli_query($conn,"
SELECT * FROM applicants
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Hasil Seleksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

Hasil Seleksi

</h2>

<div class="card p-4">

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>NISN</th>
<th>Jurusan</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($d = mysqli_fetch_assoc($data)): ?>

<tr>

<td><?= $d['nisn'] ?></td>

<td><?= $d['major'] ?></td>

<td>

<?php if($d['status'] == 'passed'): ?>

<span class="badge bg-success">

Lulus

</span>

<?php elseif($d['status'] == 'failed'): ?>

<span class="badge bg-danger">

Tidak Lulus

</span>

<?php else: ?>

<span class="badge bg-warning text-dark">

Pending

</span>

<?php endif; ?>

</td>

<td>

<a href="update_result.php?id=<?= $d['id'] ?>&status=passed"
class="btn btn-success btn-sm">

Lulus

</a>

<a href="update_result.php?id=<?= $d['id'] ?>&status=failed"
class="btn btn-danger btn-sm">

Tidak Lulus

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>