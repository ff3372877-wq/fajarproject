<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Diri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f0fe;
        }
        .card {
            width: 400px;
            margin: 100px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 {
            color: #1a73e8;
        }
        p {
            font-size: 16px;
        }
    </style>
</head>
<body>

<?php
$namaLengkap = "Fajar Kasep";
$umur = 16;
$tinggiBadan = 175.5;
$statusPelajar = true;

$status = $statusPelajar ? "Pelajar" : "Bukan Pelajar";
?>

<div class="card">
    <h2>Profil Siswa</h2>
    <p><strong>Nama:</strong> <?= $namaLengkap ?></p>
    <p><strong>Umur:</strong> <?= $umur ?> tahun</p>
    <p><strong>Tinggi Badan:</strong> <?= $tinggiBadan ?> cm</p>
    <p><strong>Status:</strong> <?= $status ?></p>
</div>

</body>
</html>
