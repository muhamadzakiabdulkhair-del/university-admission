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

if(isset($_POST['upload'])){

    $document_name = $_FILES['document']['name'];

    $tmp = $_FILES['document']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../uploads/".$document_name
    );

    mysqli_query($conn,"
    INSERT INTO documents(
    applicant_id,
    document_name,
    file_path,
    status
    ) VALUES(
    '".$applicant['id']."',
    '$document_name',
    '$document_name',
    'pending'
    )
    ");

    header("Location: dashboard.php");
exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Dokumen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="/university-admission/assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card p-4 shadow">

<h2 class="mb-4">

Upload Dokumen

</h2>

<?php if(isset($success)): ?>

<div class="alert alert-success">

Dokumen berhasil diupload

</div>

<?php endif; ?>

<form method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Upload Dokumen</label>

<input type="file"
name="document"
class="form-control"
required>

</div>

<button type="submit"
name="upload"
class="btn btn-primary w-100">

Upload Dokumen

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>