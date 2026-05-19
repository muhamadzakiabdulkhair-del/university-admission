<?php

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$applicant = mysqli_fetch_assoc(

mysqli_query($conn,"
SELECT * FROM applicants
WHERE user_id='".$_SESSION['id']."'
")

);

$applicant_id = $applicant['id'];

$payment = mysqli_fetch_assoc(

mysqli_query($conn,"
SELECT * FROM payments
WHERE applicant_id='$applicant_id'
")

);

?>

<!DOCTYPE html>
<html>
<head>

<title>Pembayaran Registrasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow-lg border-0 rounded-4 p-5">

<h2 class="mb-4">
Pembayaran Registrasi
</h2>

<?php if(!$payment): ?>

<form action="process_payment.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Upload Bukti Pembayaran</label>

<input type="file"
name="payment_proof"
class="form-control">

</div>

<button class="btn btn-primary">

Upload Pembayaran

</button>

</form>

<?php else: ?>

<div class="alert alert-info">

<h5>
Status Pembayaran :
<?= $payment['status'] ?>
</h5>

</div>

<a href="../uploads/<?= $payment['payment_proof'] ?>"
target="_blank"
class="btn btn-success">

Lihat Bukti Pembayaran

</a>

<?php endif; ?>

</div>

</div>

</div>

</div>

</body>
</html>