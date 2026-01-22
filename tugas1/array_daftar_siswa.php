<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nilai Ujian Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        table {
            border-collapse: collapse;
            margin: 50px auto;
            width: 60%;
            background-color: white;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .lulus {
            color: green;
            font-weight: bold;
        }
        .tidak-lulus {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php
$siswa = [
    ["nama" => "Andi", "nilai" => 80],
    ["nama" => "Budi", "nilai" => 65],
    ["nama" => "Caca", "nilai" => 90]
];

echo "<table>";
echo "<tr>
        <th>Nama</th>
        <th>Nilai</th>
        <th>Status</th>
      </tr>";

foreach ($siswa as $data) {
    if ($data["nilai"] < 75) {
        $status = "Tidak Lulus";
        $class = "tidak-lulus";
    } else {
        $status = "Lulus";
        $class = "lulus";
    }

    echo "<tr>
            <td>{$data['nama']}</td>
            <td>{$data['nilai']}</td>
            <td class='$class'>$status</td>
          </tr>";
}

echo "</table>";
?>

</body>
</html>
