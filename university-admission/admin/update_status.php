<?php

require_once '../config/database.php';

$id = $_GET['id'];

$status = $_GET['status'];

mysqli_query($conn,"
UPDATE applicants
SET status='$status'
WHERE id='$id'
");

header(
"Location: applicants.php"
);