<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Monitoring – SmartFlood Sensor</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
    <?php require_once BASE_PATH . '/Views/layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <div>
                <div class="topbar-title">Data Monitoring</div>
                <div class="topbar-breadcrumb">Dashboard / Data Monitoring Banjir</div>
            </div>
        </div>

        <div class="page-content">

            <?php if (!empty($_GET['saved'])): ?>
                <div class="alert alert-success">✅ Data monitoring berhasil ditambahkan.</div>
            <?php endif; ?>
            <?php if (!empty($_GET['updated'])): ?>
                <div class="alert alert-info">✏️ Data monitoring berhasil diperbarui.</div>
            <?php endif; ?>
            <?php if (!empty($_GET['deleted'])): ?>
                <div class="alert alert-danger">🗑️ Data monitoring berhasil dihapus.</div>
            <?php endif; ?>

            <div class="page-header">
                <div>
                    <div class="page-title">📊 Data Monitoring Banjir</div>
                    <div class="page-subtitle">Kelola seluruh data monitoring ketinggian air Anda</div>
                </div>
                <a href="<?= BASE_URL ?>/?page=monitoring&action=create" class="btn btn-primary" style="width:auto">
                    + Tambah Monitoring
                </a>
            </div>

            <div class="card">
                <div class="card-body" style="padding:0">
                    <?php if (empty($data)): ?>
                        <div style="padding:60px;text-align:center;color:var(--text-muted)">
                            <div style="font-size:40px;margin-bottom:12px">💧</div>
                            <div style="font-size:16px;font-weight:600;color:var(--text-secondary)">Belum ada data monitoring</div>
                            <div style="margin-top:8px;margin-bottom:20px;font-size:14px">Mulai tambahkan data ketinggian air sungai</div>
                            <a href="<?= BASE_URL ?>/?page=monitoring&action=create" class="btn btn-primary" style="width:auto">Tambah Data Pertama</a>
                        </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Lokasi Sungai</th>
                                    <th>Waktu Pengukuran</th>
                                    <th>Tinggi Air</th>
                                    <th>Status Banjir</th>
                                    <th>Deskripsi</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $i => $row): ?>
                                <tr>
                                    <td style="color:var(--text-muted)"><?= $i + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($row['lokasi_sungai']) ?></strong></td>
                                    <td style="white-space:nowrap"><?= date('d/m/Y H:i', strtotime($row['waktu_pengukuran'])) ?></td>
                                    <td><strong><?= number_format($row['tinggi_air'], 1) ?> cm</strong></td>
                                    <td>
                                        <?php
                                        $st  = $row['status_banjir'];
                                        $cls = strtolower($st);
                                        $ico = $st === 'Aman' ? '✅' : ($st === 'Waspada' ? '⚠️' : '🚨');
                                        ?>
                                        <span class="badge badge-<?= $cls ?>"><?= $ico ?> <?= $st ?></span>
                                    </td>
                                    <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-secondary);font-size:13px">
                                        <?= htmlspecialchars($row['deskripsi']) ?>
                                    </td>
                                    <td>
                                        <?php if ($row['foto_bukti'] && file_exists(BASE_PATH . '/Uploads/' . $row['foto_bukti'])): ?>
                                            <a href="<?= BASE_URL ?>/Uploads/<?= urlencode($row['foto_bukti']) ?>" target="_blank">
                                                <img src="<?= BASE_URL ?>/Uploads/<?= urlencode($row['foto_bukti']) ?>"
                                                     class="file-thumb" alt="foto">
                                            </a>
                                        <?php else: ?>
                                            <span style="color:var(--text-muted);font-size:12px"><?= htmlspecialchars($row['foto_bukti']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="white-space:nowrap">
                                        <a href="<?= BASE_URL ?>/?page=monitoring&action=edit&id=<?= $row['id'] ?>"
                                           class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <a href="<?= BASE_URL ?>/?page=monitoring&action=delete&id=<?= $row['id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin hapus data ini? File foto juga akan dihapus.')">
                                           🗑️ Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
