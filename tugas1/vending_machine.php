<?php
// Data produk
$produk = [
    1 => ["nama" => "Kopi", "harga" => 15000, "stok" => 5],
    2 => ["nama" => "Teh",  "harga" => 10000, "stok" => 5],
    3 => ["nama" => "Air",  "harga" => 5000,  "stok" => 5],
];

// Input saldo
echo "Masukkan saldo awal anda: Rp ";
$saldo = (int) trim(fgets(STDIN));

$totalBelanja = 0;

while (true) {
    echo "\n=== MENU VENDING MACHINE ===\n";
    foreach ($produk as $key => $item) {
        echo "$key. {$item['nama']} (Rp {$item['harga']}) - Stok: {$item['stok']}\n";
    }
    echo "4. Cek Saldo\n";
    echo "5. Selesai\n";
    echo "Pilih menu (1-5): ";

    $pilihan = trim(fgets(STDIN));

    if (in_array($pilihan, ["1", "2", "3"])) {
        $item = &$produk[$pilihan];

        if ($item["stok"] <= 0) {
            echo "Maaf, stok {$item['nama']} habis!\n";
        } elseif ($saldo < $item["harga"]) {
            echo "Saldo tidak cukup!\n";
        } else {
            $item["stok"]--;
            $saldo -= $item["harga"];
            $totalBelanja += $item["harga"];
            echo "Berhasil membeli {$item['nama']}.\n";
        }

    } elseif ($pilihan == "4") {
        echo "Saldo anda saat ini: Rp $saldo\n";

    } elseif ($pilihan == "5") {
        echo "\n=== TRANSAKSI SELESAI ===\n";
        echo "Total belanja : Rp $totalBelanja\n";
        echo "Sisa saldo    : Rp $saldo\n";
        echo "Terima kasih!\n";
        break;

    } else {
        echo "Pilihan tidak valid!\n";
    }
}
?>
