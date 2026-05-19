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

$file = $_FILES['payment_proof']['name'];

$tmp = $_FILES['payment_proof']['tmp_name'];

$upload_dir = "../uploads/";

if(!is_dir($upload_dir)){

    mkdir($upload_dir, 0777, true);

}

move_uploaded_file(
    $tmp,
    $upload_dir.$file
);
mysqli_query($conn,"
INSERT INTO payments(
    applicant_id,
    payment_proof
) VALUES(
    '$applicant_id',
    '$file'
)
");

echo "

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>

Swal.fire({
    icon:'success',
    title:'Berhasil',
    text:'Bukti pembayaran berhasil diupload'
}).then(() => {

    window.location='payment.php';

});

</script>

";