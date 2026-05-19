<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$data = mysqli_query($conn,"
SELECT
documents.*,
applicants.nisn
FROM documents

JOIN applicants
ON documents.applicant_id = applicants.id
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Review Dokumen</title>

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
Review Dokumen
</h2>

<div class="card p-4">

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>NISN</th>
<th>Dokumen</th>
<th>File</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($data)): ?>

<tr>

<td>
<?= $row['nisn'] ?>
</td>

<td>
<?= $row['document_name'] ?>
</td>

<td>

<a href="../uploads/<?= $row['file_path'] ?>"
target="_blank"
class="btn btn-primary btn-sm">

Download

</a>

</td>

<td>

<?php if($row['status'] == 'approved'): ?>

<span class="badge bg-success">
Approved
</span>

<?php elseif($row['status'] == 'rejected'): ?>

<span class="badge bg-danger">
Rejected
</span>

<?php else: ?>

<span class="badge bg-warning">
Pending
</span>

<?php endif; ?>

</td>

<td>

<a href="approve_document.php?id=<?= $row['id'] ?>"
class="btn btn-success btn-sm">

Approve

</a>

<a href="reject_document.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm">

Reject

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