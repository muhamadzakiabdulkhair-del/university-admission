<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/auth_check.php';

require_once '../config/database.php';

$user_id = $_SESSION['id'];

$nisn = $_POST['nisn'];

$school_origin = $_POST['school_origin'];

$major = $_POST['major'];

$phone = $_POST['phone'];

$address = $_POST['address'];

$photo = $_FILES['photo']['name'];

$tmp = $_FILES['photo']['tmp_name'];

$upload_dir = "../uploads/";

if(!is_dir($upload_dir)){

    mkdir($upload_dir, 0777, true);

}

move_uploaded_file(
    $tmp,
    $upload_dir.$photo
);

$query = mysqli_query($conn,"
INSERT INTO applicants(
    user_id,
    nisn,
    school_origin,
    major,
    phone,
    address,
    photo,
    status
) VALUES(
    '$user_id',
    '$nisn',
    '$school_origin',
    '$major',
    '$phone',
    '$address',
    '$photo',
    'pending'
)
");

if($query){

    header("Location: dashboard.php?success=1");
    exit;

}else{

    echo mysqli_error($conn);

}