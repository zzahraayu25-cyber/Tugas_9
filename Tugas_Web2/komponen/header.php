<?php
// Pastikan file koneksi.php sudah di-include sebelum memanggil header ini di file lain.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            min-height: 100vh;
            padding-top: 50px;
        }
        .container-custom {
            max-width: 1100px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }
        .header-title {
            color: #e91e63; /* Pink Cerah */
            font-weight: 600;
            margin-bottom: 30px;
        }
        .btn-kembali {
            background-color: #e91e63;
            border-color: #e91e63;
            color: white;
            transition: all 0.3s;
        }
        .btn-kembali:hover {
            background-color: #c2185b;
            border-color: #c2185b;
            transform: scale(1.02);
            color: white;
        }

        .table thead th {
            background-color: #f48fb1; 
            color: white;
            font-weight: 600;
            vertical-align: middle;
            border-bottom: none;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>
<body>

<div class="container container-custom">
    <a href="index.php" class="btn btn-kembali mb-4">
        ← Kembali ke Menu Utama
    </a>