<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

if(isset($_POST['submit'])){

    $title = $_POST['title'];

    $exam_date = $_POST['exam_date'];

    $exam_time = $_POST['exam_time'];

    $location = $_POST['location'];

    mysqli_query($conn,"
    INSERT INTO exams(
        title,
        exam_date,
        exam_time,
        location
    ) VALUES(
        '$title',
        '$exam_date',
        '$exam_time',
        '$location'
    )
    ");

}

$data = mysqli_query($conn,"
SELECT * FROM exams
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Ujian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container-fluid">

<div class="row">

<div class="col-md-2 p-0">

<?php include '../includes/sidebar.php'; ?>

</div>

<div class="col-md-10 p-4">

<h2 class="mb-4">
Manajemen Ujian
</h2>

<div class="card p-4 mb-4">

<form method="POST">

<div class="row">

<div class="col-md-3">

<input type="text"
name="title"
placeholder="Nama Ujian"
class="form-control">

</div>

<div class="col-md-3">

<input type="date"
name="exam_date"
class="form-control">

</div>

<div class="col-md-2">

<input type="time"
name="exam_time"
class="form-control">

</div>

<div class="col-md-2">

<input type="text"
name="location"
placeholder="Lokasi"
class="form-control">

</div>

<div class="col-md-2">

<button
name="submit"
class="btn btn-primary w-100">

Tambah

</button>

</div>

</div>

</form>

</div>

<div class="card p-4">

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>Nama Ujian</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Lokasi</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($data)): ?>

<tr>

<td><?= $row['title'] ?></td>

<td><?= $row['exam_date'] ?></td>

<td><?= $row['exam_time'] ?></td>

<td><?= $row['location'] ?></td>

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