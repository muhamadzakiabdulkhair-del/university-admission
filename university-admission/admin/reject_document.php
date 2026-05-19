<?php

require_once '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE documents
SET status='rejected'
WHERE id='$id'
");

header(
"Location: document_review.php"
);