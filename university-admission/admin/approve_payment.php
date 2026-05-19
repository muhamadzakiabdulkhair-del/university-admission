<?php

require_once '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE payments
SET status='approved'
WHERE id='$id'
");

header("Location: payments.php");
exit;