<?php

// Sanitasi teks agar aman ditampilkan
function bersihkan(string $teks): string {
    return htmlspecialchars(trim($teks), ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi rupiah
function rupiah(float|int $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Menghitung total pembayaran
function hitungTotalBayar(
    string $layanan,
    int $jumlah,
    bool $isMember = false
): float {

    switch ($layanan) {
        case 'Print Hitam':
            $tarif = 500;
            break;

        case 'Print Warna':
            $tarif = 1500;
            break;

        case 'Fotokopi':
            $tarif = 300;
            break;

        case 'Jilid Spiral':
            $tarif = 10000;
            break;

        default:
            $tarif = 0;
    }

    $subtotal = $tarif * $jumlah;

    // Diskon 10% jika jumlah lebih dari 100
    $diskon = ($jumlah > 100) ? 0.10 : 0.0;

    // Diskon tambahan 5% untuk member
    if ($isMember) {
        $diskon += 0.05;
    }

    return $subtotal * (1 - $diskon);
}

// Menghitung statistik transaksi
function hitungRekap(array $daftarTransaksi): array {

    $totalTransaksi = count($daftarTransaksi);
    $totalJumlah = 0;
    $totalPendapatan = 0;

    foreach ($daftarTransaksi as $trx) {
        $totalJumlah += $trx['jumlah'];
        $totalPendapatan += $trx['total'];
    }

    $rataRata = $totalTransaksi > 0
        ? $totalPendapatan / $totalTransaksi
        : 0;

    return [
        'totalTransaksi' => $totalTransaksi,
        'totalJumlah' => $totalJumlah,
        'totalPendapatan' => $totalPendapatan,
        'rataRata' => $rataRata
    ];
}
?>
