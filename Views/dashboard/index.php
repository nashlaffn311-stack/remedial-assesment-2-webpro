<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – SmartFlood Sensor</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
    <?php require_once BASE_PATH . '/Views/layouts/sidebar.php'; ?>
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div>
                <div class="topbar-title">Dashboard</div>
                <div class="topbar-breadcrumb">Selamat datang, <?= htmlspecialchars($_SESSION['user_nama']) ?>!</div>
            </div>
            <div style="font-size:13px;color:var(--text-secondary)">
                <?= date('d M Y, H:i') ?> WIB
            </div>
        </div>
        <div class="page-content">
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">💧</div>
                    <div>
                        <div class="stat-value"><?= $total ?></div>
                        <div class="stat-label">Total Monitoring</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">✅</div>
                    <div>
                        <div class="stat-value" style="color:var(--status-aman)"><?= $aman ?></div>
                        <div class="stat-label">Status Aman</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon yellow">⚠️</div>
                    <div>
                        <div class="stat-value" style="color:var(--status-waspada)"><?= $waspada ?></div>
                        <div class="stat-label">Status Waspada</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">🚨</div>
                    <div>
                        <div class="stat-value" style="color:var(--status-bahaya)"><?= $bahaya ?></div>
                        <div class="stat-label">Status Bahaya</div>
                    </div>
                </div>
            </div>
            <!-- Latest Monitoring -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">📋 Data Monitoring Terbaru</div>
                    <a href="<?= BASE_URL ?>/?page=monitoring" class="btn btn-secondary btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body" style="padding:0">
                    <?php if (empty($latest)): ?>
                        <div style="padding:40px;text-align:center;color:var(--text-muted)">
                            Belum ada data monitoring. <a href="<?= BASE_URL ?>/?page=monitoring&action=create">Tambah sekarang</a>
                        </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Lokasi Sungai</th>
                                    <th>Waktu</th>
                                    <th>Tinggi Air</th>
                                    <th>Status</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latest as $row): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($row['lokasi_sungai']) ?></strong></td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['waktu_pengukuran'])) ?></td>
                                    <td><strong><?= number_format($row['tinggi_air'], 1) ?> cm</strong></td>
                                    <td>
                                        <?php
                                        $st = $row['status_banjir'];
                                        $cls = strtolower($st);
                                        $emoji = $st === 'Aman' ? '✅' : ($st === 'Waspada' ? '⚠️' : '🚨');
                                        ?>
                                        <span class="badge badge-<?= $cls ?>"><?= $emoji ?> <?= $st ?></span>
                                    </td>
                                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-secondary)">
                                        <?= htmlspecialchars($row['deskripsi']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /page-content -->
    </div><!-- /main-content -->
</div>
</body>
</html>
