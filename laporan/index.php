
<?php
include '../db.php';

// Mengambil tanggal dari form
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

// Query dasar
$sql = "
    SELECT
        pembayaran.kd_pembayaran,
        pembayaran.invoice,
        pembayaran.tgl_bayar,
        user.username,
        COALESCE(
            SUM(detail_pembayaran.harga_jual * detail_pembayaran.qty),
            0
        ) AS total
    FROM pembayaran
    LEFT JOIN user
        ON pembayaran.kd_user = user.kd_user
    LEFT JOIN detail_pembayaran
        ON pembayaran.kd_pembayaran = detail_pembayaran.kd_pembayaran
";

// Filter tanggal
$filter = [];

if ($tanggal_awal != '' && $tanggal_akhir != '') {
    $awal = mysqli_real_escape_string($conn, $tanggal_awal);
    $akhir = mysqli_real_escape_string($conn, $tanggal_akhir);

    $filter[] = "pembayaran.tgl_bayar BETWEEN '$awal' AND '$akhir'";
} elseif ($tanggal_awal != '') {
    $awal = mysqli_real_escape_string($conn, $tanggal_awal);
    $filter[] = "pembayaran.tgl_bayar >= '$awal'";
} elseif ($tanggal_akhir != '') {
    $akhir = mysqli_real_escape_string($conn, $tanggal_akhir);
    $filter[] = "pembayaran.tgl_bayar <= '$akhir'";
}

if (count($filter) > 0) {
    $sql .= " WHERE " . implode(" AND ", $filter);
}

$sql .= "
    GROUP BY pembayaran.kd_pembayaran
    ORDER BY pembayaran.tgl_bayar DESC
";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$data_laporan = [];
$total_pendapatan = 0;

while ($row = mysqli_fetch_assoc($query)) {
    $data_laporan[] = $row;
    $total_pendapatan += (float)$row['total'];
}

// Tahun untuk grafik
$tahun_grafik = isset($_GET['tahun'])
    ? (int)$_GET['tahun']
    : (int)date('Y');

// Menyiapkan 12 bulan
$nama_bulan = [
    'Januari', 'Februari', 'Maret',
    'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September',
    'Oktober', 'November', 'Desember'
];

$pendapatan_bulanan = array_fill(0, 12, 0);

// Mengambil total pendapatan setiap bulan
$query_grafik = mysqli_query($conn, "
    SELECT
        MONTH(p.tgl_bayar) AS bulan,
        SUM(d.harga_jual * d.qty) AS total
    FROM pembayaran p
    LEFT JOIN detail_pembayaran d
        ON p.kd_pembayaran = d.kd_pembayaran
    WHERE YEAR(p.tgl_bayar) = $tahun_grafik
    GROUP BY MONTH(p.tgl_bayar)
    ORDER BY MONTH(p.tgl_bayar)
");

if (!$query_grafik) {
    die('Grafik gagal dimuat: ' . mysqli_error($conn));
}

while ($grafik = mysqli_fetch_assoc($query_grafik)) {
    $index = (int)$grafik['bulan'] - 1;
    if ($index >= 0 && $index < 12) {
        $pendapatan_bulanan[$index] = (float)$grafik['total'];
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Transaksi</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f4f5f7;
    color: #222;
}

.container {
    max-width: 1100px;
    margin: auto;
}

h2 {
    color: #191919;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin: 20px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}

.filter {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 15px;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

input {
    padding: 11px;
    border: 1px solid #ddd;
    border-radius: 7px;
}

.total {
    font-size: 25px;
    font-weight: bold;
    color: #16a34a;
}

.btn {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
    color: white;
    background: #191919;
    border: none;
    cursor: pointer;
}

.btn-reset {
    background: #777;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: #191919;
    color: white;
}

@media(max-width:650px) {
    body {
        padding: 12px;
    }

    .filter {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-group input {
        width: 100%;
    }

    .table-wrap {
        overflow-x: auto;
    }
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .no-print {
        display: none !important;
    }

    .card {
        box-shadow: none;
    }
}
.grafik-container {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin: 20px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}

.grafik-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 20px;
}

.grafik-header select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 7px;
}

.grafik-area {
    height: 350px;
    position: relative;
}

@media print {
    .grafik-container {
        box-shadow: none;
    }
}
</style>
</head>

<body>

<div class="container">

    <h2>Laporan Transaksi</h2>
    <p>Rekapitulasi transaksi SHOES STORE</p>

    <!-- FILTER TANGGAL -->
    <div class="card no-print">

        <h3>Filter Periode Laporan</h3>

        <form method="GET" class="filter">

            <div class="filter-group">
                <label>Tanggal Awal</label>
                <input
                    type="date"
                    name="tanggal_awal"
                    value="<?= htmlspecialchars($tanggal_awal) ?>"
                >
            </div>

            <div class="filter-group">
                <label>Tanggal Akhir</label>
                <input
                    type="date"
                    name="tanggal_akhir"
                    value="<?= htmlspecialchars($tanggal_akhir) ?>"
                >
            </div>

            <button type="submit" class="btn">
                Tampilkan Laporan
            </button>

            <a href="index.php" class="btn btn-reset">
                Reset
            </a>

        </form>

    </div>

<!-- GRAFIK PENJUALAN -->
<div class="grafik-container">

    <div class="grafik-header">
        <div>
            <h3>Grafik Penjualan Bulanan</h3>
            <p>Rekap pendapatan tahun <?= $tahun_grafik ?></p>
        </div>

        <form method="GET" class="no-print">
            <input type="hidden" name="tanggal_awal"
                   value="<?= htmlspecialchars($tanggal_awal) ?>">

            <input type="hidden" name="tanggal_akhir"
                   value="<?= htmlspecialchars($tanggal_akhir) ?>">

            <label>Tahun: </label>

            <select name="tahun" onchange="this.form.submit()">
                <?php for ($t = (int)date('Y') - 5; $t <= (int)date('Y') + 1; $t++): ?>
                    <option value="<?= $t ?>"
                        <?= $tahun_grafik == $t ? 'selected' : '' ?>>
                        <?= $t ?>
                    </option>
                <?php endfor; ?>
            </select>
        </form>
    </div>

    <div class="grafik-area">
        <canvas id="grafikPenjualan"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const bulan = <?= json_encode($nama_bulan) ?>;
const pendapatan = <?= json_encode($pendapatan_bulanan) ?>;

const ctx = document.getElementById('grafikPenjualan');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: bulan,

        datasets: [{
            label: 'Pendapatan (Rp)',
            data: pendapatan,
            backgroundColor: '#f59e0b',
            borderRadius: 7
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>


    <!-- TOTAL PENDAPATAN -->
    <div class="card">

        <p>Total Pendapatan</p>

        <div class="total">
            Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
        </div>

        <p>
            Jumlah Transaksi:
            <?= count($data_laporan) ?>
        </p>

        <?php if ($tanggal_awal || $tanggal_akhir): ?>
            <p>
                Periode:
                <?= $tanggal_awal ? htmlspecialchars($tanggal_awal) : 'Semua' ?>
                sampai
                <?= $tanggal_akhir ? htmlspecialchars($tanggal_akhir) : 'Semua' ?>
            </p>
        <?php endif; ?>

    </div>

    <!-- TABEL LAPORAN -->
    <div class="card">

        <div class="no-print" style="margin-bottom:20px;">
            <button class="btn" onclick="window.print()">
                Cetak Laporan
            </button>
        </div>

        <div class="table-wrap">
        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($data_laporan) > 0): ?>

                <?php $no = 1; ?>

                <?php foreach ($data_laporan as $data): ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <?= htmlspecialchars($data['invoice'] ?? '-') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($data['tgl_bayar'] ?? '-') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($data['username'] ?? '-') ?>
                    </td>

                    <td>
                        Rp <?= number_format((float)$data['total'], 0, ',', '.') ?>
                    </td>
                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5" style="text-align:center;">
                        Tidak ada transaksi pada periode tersebut.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>
        </div>

    </div>

</div>

</body>
</html>
