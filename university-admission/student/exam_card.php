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

$exam = mysqli_fetch_assoc(

mysqli_query($conn,"
SELECT * FROM exams
ORDER BY id DESC
LIMIT 1
")

);

?>

<!DOCTYPE html>
<html>
<head>

<title>Kartu Ujian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<button onclick="downloadPDF()"
class="btn btn-danger mb-3">

Download PDF

</button>

<div class="card shadow-lg border-0 rounded-4 p-5"
id="examCard">

<div class="text-center mb-4">

<h2>
KARTU UJIAN
</h2>

<p>
Penerimaan Mahasiswa Baru
</p>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<p>

<b>NISN :</b>

<?= $applicant['nisn'] ?>

</p>

<p>

<b>Jurusan :</b>

<?= $applicant['major'] ?>

</p>

<p>

<b>Status :</b>

<?= $applicant['status'] ?>

</p>

</div>

<div class="col-md-6">

<?php if($exam): ?>

<p>

<b>Nama Ujian :</b>

<?= $exam['title'] ?>

</p>

<p>

<b>Tanggal :</b>

<?= $exam['exam_date'] ?>

</p>

<p>

<b>Jam :</b>

<?= $exam['exam_time'] ?>

</p>

<p>

<b>Lokasi :</b>

<?= $exam['location'] ?>

</p>

<?php else: ?>

<div class="alert alert-warning">

Jadwal ujian belum tersedia.

</div>

<?php endif; ?>
</div>

</div>

<div class="text-center mt-4">

<div id="qrcode"></div>

</div>

</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>

new QRCode(
document.getElementById("qrcode"),
{
    text: "<?= $applicant['nisn'] ?>",
    width: 120,
    height: 120
}
);

</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>

function downloadPDF(){

    const element =
    document.getElementById('examCard');

    html2pdf()
    .from(element)
    .save('kartu-ujian.pdf');

}

</script>

</body>
</html>