<?php
require_once 'functions.php';

// Daftar layanan yang diperbolehkan
$layananValid = [
    'Print Hitam',
    'Print Warna',
    'Fotokopi',
    'Jilid Spiral'
];

// Data transaksi awal (Seed Data)
$transaksi = [
    [
        'id' => 1,
        'pelanggan' => 'Ani Saputri',
        'layanan' => 'Print Hitam',
        'jumlah' => 40,
        'member' => false,
        'total' => hitungTotalBayar('Print Hitam', 40, false)
    ],
    [
        'id' => 2,
        'pelanggan' => 'Sri Aminah',
        'layanan' => 'Print Warna',
        'jumlah' => 25,
        'member' => true,
        'total' => hitungTotalBayar('Print Warna', 25, true)
    ],
    [
        'id' => 3,
        'pelanggan' => 'Budi Santoso',
        'layanan' => 'Fotokopi',
        'jumlah' => 150,
        'member' => false,
        'total' => hitungTotalBayar('Fotokopi', 150, false)
    ],
    [
        'id' => 4,
        'pelanggan' => 'Citra Lestari',
        'layanan' => 'Jilid Spiral',
        'jumlah' => 10,
        'member' => false,
        'total' => hitungTotalBayar('Jilid Spiral', 10, false)
    ],
    [
        'id' => 5,
        'pelanggan' => 'Rina Wulandari',
        'layanan' => 'Fotokopi',
        'jumlah' => 200,
        'member' => true,
        'total' => hitungTotalBayar('Fotokopi', 200, true)
    ]
];

// Nilai awal form
$errors = [];
$nama = '';
$layanan = '';
$jumlah = '';
$isMember = false;
$success = '';

// Proses form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['pelanggan'] ?? '');
    $layanan = $_POST['layanan'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $isMember = isset($_POST['member']);

    // Validasi nama
    if (strlen($nama) < 3) {
        $errors[] = 'Nama pelanggan minimal 3 karakter.';
    }

    // Validasi layanan
    if (!in_array($layanan, $layananValid, true)) {
        $errors[] = 'Jenis layanan tidak valid.';
    }

    // Validasi jumlah
    if (!filter_var($jumlah, FILTER_VALIDATE_INT)
        || (int)$jumlah < 1) {
        $errors[] = 'Jumlah harus minimal 1.';
    }

    // Jika tidak ada error
    if (empty($errors)) {

        $newId = count($transaksi) + 1;

        $transaksi[] = [
            'id' => $newId,
            'pelanggan' => $nama,
            'layanan' => $layanan,
            'jumlah' => (int)$jumlah,
            'member' => $isMember,
            'total' => hitungTotalBayar(
                $layanan,
                (int)$jumlah,
                $isMember
            )
        ];

        $success = 'Transaksi berhasil ditambahkan!';

        // Kosongkan form
        $nama = '';
        $layanan = '';
        $jumlah = '';
        $isMember = false;
    }
}

// Filter GET
$filterLayanan = $_GET['layanan'] ?? '';
$q = trim($_GET['q'] ?? '');

// Filter data transaksi
$hasil = array_filter($transaksi, function ($trx) use ($filterLayanan, $q) {

    $cocokLayanan = $filterLayanan === ''
        || $trx['layanan'] === $filterLayanan;

    $cocokNama = $q === ''
        || stripos($trx['pelanggan'], $q) !== false;

    return $cocokLayanan && $cocokNama;
});

// Statistik
$rekap = hitungRekap($transaksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kasir Percetakan Kampus</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="container">
        <p class="eyebrow">SISTEM APLIKASI WEB</p>
        <h1>Kasir Percetakan Kampus</h1>
        <p>Pengelolaan transaksi layanan percetakan</p>
    </div>
</header>

<main class="container">

    <!-- STATISTIK -->
    <section class="stats">

        <div class="stat">
            <span>Total Transaksi</span>
            <strong><?= $rekap['totalTransaksi'] ?></strong>
            <small>Data transaksi</small>
        </div>

        <div class="stat">
            <span>Total Lembar / Unit</span>
            <strong><?= $rekap['totalJumlah'] ?></strong>
            <small>Jumlah layanan</small>
        </div>

        <div class="stat">
            <span>Total Pendapatan</span>
            <strong><?= bersihkan(rupiah($rekap['totalPendapatan'])) ?></strong>
            <small>Seluruh transaksi</small>
        </div>

        <div class="stat">
            <span>Rata-rata / Order</span>
            <strong><?= bersihkan(rupiah($rekap['rataRata'])) ?></strong>
            <small>Per transaksi</small>
        </div>

    </section>

    <div class="layout">

        <!-- FORM TRANSAKSI -->
        <section class="panel">

            <h2>Form Input Transaksi</h2>

            <?php if ($success): ?>
                <div class="success">
                    <?= bersihkan($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error">
                    <strong>Periksa input berikut:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= bersihkan($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">

                <label for="pelanggan">Nama Pelanggan</label>

                <input
                    type="text"
                    id="pelanggan"
                    name="pelanggan"
                    value="<?= bersihkan($nama) ?>"
                    placeholder="Masukkan nama pelanggan"
                >

                <label for="layanan">Jenis Layanan</label>

                <select name="layanan" id="layanan">

                    <option value="">-- Pilih layanan --</option>

                    <?php foreach ($layananValid as $item): ?>

                        <option
                            value="<?= bersihkan($item) ?>"
                            <?= $layanan === $item ? 'selected' : '' ?>
                        >
                            <?= bersihkan($item) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="jumlah">Jumlah Lembar / Unit</label>

                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="1"
                    value="<?= bersihkan($jumlah) ?>"
                    placeholder="Masukkan jumlah"
                >

                <label class="check">
                    <input
                        type="checkbox"
                        name="member"
                        value="1"
                        <?= $isMember ? 'checked' : '' ?>
                    >
                    Status Member (diskon 5%)
                </label>

                <p class="hint">
                    Diskon 10% untuk jumlah lebih dari 100.
                    Member mendapatkan tambahan diskon 5%.
                </p>

                <button type="submit">
                    Proses & Tambah Transaksi
                </button>

            </form>

        </section>

        <!-- TABEL TRANSAKSI -->
        <section class="panel">

            <h2>Filter & Rekapitulasi Transaksi</h2>

            <form method="GET" action="index.php" class="filter">

                <div>
                    <label for="filter-layanan">Layanan</label>

                    <select name="layanan" id="filter-layanan">

                        <option value="">Semua layanan</option>

                        <?php foreach ($layananValid as $item): ?>

                            <option
                                value="<?= bersihkan($item) ?>"
                                <?= $filterLayanan === $item ? 'selected' : '' ?>
                            >
                                <?= bersihkan($item) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div>
                    <label for="q">Cari Pelanggan</label>

                    <input
                        type="search"
                        name="q"
                        id="q"
                        value="<?= bersihkan($q) ?>"
                        placeholder="Nama pelanggan..."
                    >
                </div>

                <button type="submit">Filter GET</button>

                <a href="index.php" class="reset">Reset</a>

            </form>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Jumlah</th>
                            <th>Member</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($hasil)): ?>

                            <tr>
                                <td colspan="6" class="empty">
                                    Tidak ada transaksi ditemukan.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php $no = 1; ?>

                            <?php foreach ($hasil as $trx): ?>

                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= bersihkan($trx['pelanggan']) ?>
                                    </td>

                                    <td>
                                        <?= bersihkan($trx['layanan']) ?>
                                    </td>

                                    <td>
                                        <?= (int)$trx['jumlah'] ?>
                                    </td>

                                    <td>
                                        <?= $trx['member']
                                            ? 'Ya (5%)'
                                            : 'Tidak' ?>
                                    </td>

                                    <td class="money">
                                        <?= bersihkan(rupiah($trx['total'])) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </div>

    <footer>
        UTS PHP Native | HTML5 | CSS3 | Tanpa JavaScript
    </footer>

</main>

</body>
</html>
