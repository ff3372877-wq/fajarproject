<?php
// Membuat array asosiatif untuk data produk
$produk = [
    "nama_barang" => "Laptop Gaming",
    "merk" => "Asus",
    "harga" => 15000000,
    "status_aktif" => true
];

// Menampilkan data sesuai format yang diminta
echo "Produk {$produk['merk']} {$produk['nama_barang']} dijual dengan harga Rp {$produk['harga']}.";
?>