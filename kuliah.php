<?php

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_praktikum';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!($conn)) {
    echo '<div style="font-family:Segoe UI; padding:20px; background:#fee2e2; color:#991b1b; border-radius:8px; margin:20px;">'
       . '<strong>Koneksi Gagal:</strong> ' . mysqli_connect_error() 
       . '</div>';
    exit;
}
mysqli_set_charset($conn, 'utf8mb4');

// --- Query Mengambil Data Mata Kuliah ---
$query_mk = "SELECT kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu 
             FROM matakuliah 
             ORDER BY semester ASC, nama_mk ASC";
$result_mk = mysqli_query($conn, $query_mk);

// --- Query Statistik (Total SKS & Total MK) ---
$query_stat = "SELECT SUM(sks) AS total_sks, COUNT(*) AS total_mk FROM matakuliah";
$result_stat = mysqli_query($conn, $query_stat);
$data_stat = mysqli_fetch_assoc($result_stat);
$total_sks = $data_stat['total_sks'] ?? 0;
$total_mk  = $data_stat['total_mk'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Mata Kuliah</title>
    <style>
        :root {
            --primary: #0f766e;
            --primary-light: #ccfbf1;
            --bg-color: #f8fafc;
            --text-main: #334155;
            --border-color: #e2e8f0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
        }
        .wrapper {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .header-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header-title h1 {
            margin: 0;
            font-size: 24px;
            color: var(--primary);
        }
        .header-title span {
            font-size: 13px;
            color: #64748b;
        }
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: var(--primary-light);
            border: 1px solid #99f6e4;
            padding: 15px 20px;
            border-radius: 8px;
        }
        .stat-card h3 {
            margin: 0 0 5px 0;
            font-size: 13px;
            color: #115e59;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stat-card p {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
            color: #0f5132;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        thead th {
            background: var(--primary);
            color: #ffffff;
            font-weight: 600;
        }
        tbody tr:hover {
            background: #f1f5f9;
        }
        .badge {
            background: #e2e8f0;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .badge.wajib {
            background: #dbeafe;
            color: #1d4ed8;
        }
        .footer-note {
            margin-top: 25px;
            text-align: right;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="header-title">
            <h1>Daftar Mata Kuliah Aktif</h1>
            <span>Database: db_praktikum</span>
        </div>

        <!-- Kartu Ringkasan Statistik -->
        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Mata Kuliah</h3>
                <p><?php echo $total_mk; ?> MK</p>
            </div>
            <div class="stat-card">
                <h3>Akumulasi SKS</h3>
                <p><?php echo $total_sks; ?> SKS</p>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th style="text-align: center;">SKS</th>
                        <th style="text-align: center;">Sem</th>
                        <th>Jenis</th>
                        <th>Dosen Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 1;
                    if (mysqli_num_rows($result_mk) > 0) {
                        while ($row = mysqli_fetch_assoc($result_mk)) {
                            // Cek jenis MK untuk styling badge sederhana
                            $jenis_mk = htmlspecialchars($row['jenis']);
                            $badge_class = (stripos($jenis_mk, 'wajib') !== false) ? 'badge wajib' : 'badge';

                            echo "<tr>";
                            echo "<td>" . $nomor++ . "</td>";
                            echo "<td><strong>" . htmlspecialchars($row['kode_mk']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
                            echo "<td style=\"text-align: center;\">" . htmlspecialchars($row['sks']) . "</td>";
                            echo "<td style=\"text-align: center;\">" . htmlspecialchars($row['semester']) . "</td>";
                            echo "<td><span class=\"" . $badge_class . "\">" . $jenis_mk . "</span></td>";
                            echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan=\"7\" style=\"text-align:center; padding: 20px; color:#64748b;\">Belum ada data tersedia.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="footer-note">
            Praktikum Pemrograman Web &bull; <?php echo date('Y'); ?>
        </div>
    </div>

    <?php mysqli_close($conn); ?>
</body>
</html>