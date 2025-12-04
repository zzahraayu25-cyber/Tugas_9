<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Utama - Data Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            min-height: 100vh;
            padding-top: 50px;
        }
        .container-custom {
            max-width: 900px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }
        .header-title {
            color: #e91e63; 
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 40px;
            border-bottom: 3px solid #f06292;
            display: inline-block;
            padding-bottom: 10px;
        }
        .card-menu {
            border: none;
            border-radius: 15px;
            background-color: #f48fb1; 
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(233, 30, 99, 0.3);
            text-decoration: none !important; 
            color: white;
            font-weight: 600;
        }
        .card-menu:hover {
            background-color: #e91e63; 
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(233, 30, 99, 0.6);
            color: white;
        }
        .card-body {
            text-align: center;
        }
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<p>Nama : Zahra Ayu Trisna <br>
    NIM : 202404019</p>
<div class="container container-custom">
    <h1 class="header-title text-center">Sistem Informasi Akademik</h1>
    <p class="text-center text-muted fs-5 mb-5">Pilih data yang ingin Anda kelola:</p>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <div class="col">
            <a href="dosen.php" class="card card-menu h-100">
                <div class="card-body">
                    <h5 class="card-title mt-2">Data Dosen</h5>
                    <p class="card-text">Kelola data seluruh staf pengajar.</p>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="mahasiswa.php" class="card card-menu h-100">
                <div class="card-body">
                    <h5 class="card-title mt-2">Data Mahasiswa</h5>
                    <p class="card-text">Kelola data seluruh peserta didik.</p>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="matkul.php" class="card card-menu h-100">
                <div class="card-body">
                    <h5 class="card-title mt-2">Data Mata Kuliah</h5>
                    <p class="card-text">Lihat daftar mata kuliah yang tersedia.</p>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="nilai.php" class="card card-menu h-100">
                <div class="card-body">
                    <h5 class="card-title mt-2">Data Nilai</h5>
                    <p class="card-text">Lihat rekap nilai mahasiswa.</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>