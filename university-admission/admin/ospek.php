<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

if(isset($_POST['submit'])){

    $title = $_POST['title'];

    $ospek_date = $_POST['ospek_date'];

    $ospek_time = $_POST['ospek_time'];

    $location = $_POST['location'];

    $description = $_POST['description'];

    mysqli_query($conn,"
    INSERT INTO ospek(
        title,
        ospek_date,
        ospek_time,
        location,
        description
    ) VALUES(
        '$title',
        '$ospek_date',
        '$ospek_time',
        '$location',
        '$description'
    )
    ");

}

$data = mysqli_query($conn,"
SELECT * FROM ospek
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Manajemen OSPEK</title>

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
Manajemen OSPEK
</h2>

<div class="card p-4 mb-4">

<form method="POST">

<div class="mb-3">

<label>Judul</label>

<input type="text"
name="title"
class="form-control">

</div>

<div class="row">

<div class="col-md-4">

<input type="date"
name="ospek_date"
class="form-control">

</div>

<div class="col-md-4">

<input type="time"
name="ospek_time"
class="form-control">

</div>

<div class="col-md-4">

<input type="text"
name="location"
placeholder="Lokasi"
class="form-control">

</div>

</div>

<div class="mt-3">

<textarea
name="description"
class="form-control"
rows="5"
placeholder="Deskripsi kegiatan OSPEK"></textarea>

</div>

<button
name="submit"
class="btn btn-primary mt-3">

Simpan

</button>

</form>

</div>

<div class="card p-4">

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>Judul</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Lokasi</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($data)): ?>

<tr>

<td><?= $row['title'] ?></td>

<td><?= $row['ospek_date'] ?></td>

<td><?= $row['ospek_time'] ?></td>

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