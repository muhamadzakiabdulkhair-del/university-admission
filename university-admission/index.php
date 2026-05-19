<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>University Admission</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background: #f4f7fb;
            font-family: 'Poppins', sans-serif;
        }

        .hero{
            min-height:100vh;
            display:flex;
            align-items:center;
            background: linear-gradient(135deg,#0d6efd,#001f3f);
            color:white;
        }

        .hero img{
            width:100%;
            border-radius:20px;
            box-shadow:0 10px 40px rgba(0,0,0,.3);
        }

        .btn-custom{
            padding:14px 30px;
            border-radius:50px;
            font-weight:bold;
        }

        .card-step{
            border:none;
            border-radius:20px;
            transition:.3s;
            box-shadow:0 5px 20px rgba(0,0,0,.1);
        }

        .card-step:hover{
            transform:translateY(-10px);
        }

    </style>
</head>
<body>

<section class="hero">

<div class="container">
<div class="row align-items-center">

<div class="col-lg-6">
<h1 class="display-4 fw-bold">
University Admission System
</h1>

<p class="lead mt-4">
Sistem penerimaan mahasiswa baru modern,
elegan, cepat dan profesional.
</p>

<a href="auth/register.php"
class="btn btn-warning btn-custom">
Daftar Sekarang
</a>

<a href="auth/login.php"
class="btn btn-light btn-custom">
Login
</a>

</div>

<div class="col-lg-6">
<img src="assets/img/admission.jpg">
</div>

</div>
</div>

</section>

<section class="py-5">

<div class="container">

<h2 class="text-center fw-bold mb-5">
Alur Pendaftaran
</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card card-step p-4 text-center">

<i class="fa fa-user-plus fa-3x text-primary mb-3"></i>

<h4>Pendaftaran</h4>

<p>Mahasiswa mengisi formulir online.</p>

</div>
</div>

<div class="col-md-4">
<div class="card card-step p-4 text-center">

<i class="fa fa-file fa-3x text-warning mb-3"></i>

<h4>Seleksi Berkas</h4>

<p>Admin melakukan review dokumen.</p>

</div>
</div>

<div class="col-md-4">
<div class="card card-step p-4 text-center">

<i class="fa fa-school fa-3x text-success mb-3"></i>

<h4>Ujian</h4>

<p>Peserta mengikuti tes masuk.</p>

</div>
</div>

</div>

</div>

</section>

</body>
</html>