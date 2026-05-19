<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$data =
mysqli_query(
$conn,
"SELECT * FROM applicants"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pendaftar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow-lg border-0 rounded-4 p-4">

<h3 class="mb-4">
Data Pendaftar
</h3>

<table id="myTable"
class="table table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>NISN</th>
<th>Sekolah</th>
<th>Jurusan</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while($row =
mysqli_fetch_assoc($data)):
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nisn'] ?></td>

<td>
<?= $row['school_origin'] ?>
</td>

<td><?= $row['major'] ?></td>

<td>

<span class="badge bg-success">

<?= $row['status'] ?>

</span>

</td>
<td>

<a href="update_status.php?id=<?= $row['id'] ?>&status=passed"
class="btn btn-success btn-sm">

Lulus

</a>

<a href="update_status.php?id=<?= $row['id'] ?>&status=failed"
class="btn btn-danger btn-sm">

Gagal

</a>

</td>
</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>

new DataTable('#myTable');

</script>

</body>
</html>