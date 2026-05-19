<?php

session_start();

require_once '../config/database.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE email='$email'
");

$user = mysqli_fetch_assoc($query);

if($user){

    if(password_verify($password,$user['password'])){

        $_SESSION['login'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        }else{
            header("Location: ../student/dashboard.php");
        }

    }else{
        echo "Password salah";
    }

}else{
    echo "Email tidak ditemukan";
}