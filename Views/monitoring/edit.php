<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Monitoring – SmartFlood Sensor</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
    <?php require_once BASE_PATH . '/Views/layouts/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div>
                <div class="topbar-title">Edit Monitoring</div>
                <div class="topbar-breadcrumb">Dashboard / Data Monitoring / Edit</div>
            </div>
        </div>
        <div class="page-content">
            <div class="page-header">
                <div>
                    <div class="page-title">✏️ Edit Data Monitoring</div>
                    <div class="page-subtitle">Perbarui data ketinggian air: <strong><?= htmlspecialchars($row['lokasi_sungai']) ?></strong></div>
                </div>
                <a href="<?= BASE_URL ?>/?page=monitoring" class="btn btn-secondary" style="width:auto">← Kembali</a>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <div class="card" style="max-width:720px">
                <div class="card-header">
                    <div class="card-title">📋 Form Edit Monitoring</div>
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="<?= BASE_URL ?>/?page=monitoring&action=update"
                          enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($row['foto_bukti']) ?>">

                        <div class="form-group">
                            <label class="form-label">Lokasi Sungai / Titik Pengukuran</label>
                            <input type="text" name="lokasi_sungai" class="form-control"
                                   value="<?= htmlspecialchars($row['lokasi_sungai']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Waktu Pengukuran</label>
                            <input type="datetime-local" name="waktu_pengukuran" class="form-control"
                                   value="<?= date('Y-m-d\TH:i', strtotime($row['waktu_pengukuran'])) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tinggi Air (cm)</label>
                            <input type="number" name="tinggi_air" class="form-control"
                                   step="0.1" min="0"
                                   value="<?= $row['tinggi_air'] ?>" required>
                            <small style="color:var(--text-muted);font-size:12px;margin-top:4px;display:block">
                                Status otomatis: 0–50cm = Aman | 51–100cm = Waspada | &gt;100cm = Bahaya
                            </small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi Kondisi Lapangan</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                        </div>
                        <!-- Current photo -->
                        <div class="form-group">
                            <label class="form-label">Foto Bukti Saat Ini</label>
                            <?php if ($row['foto_bukti'] && file_exists(BASE_PATH . '/Uploads/' . $row['foto_bukti'])): ?>
                                <div style="margin-bottom:10px">
                                    <a href="<?= BASE_URL ?>/Uploads/<?= urlencode($row['foto_bukti']) ?>" target="_blank">
                                        <img src="<?= BASE_URL ?>/Uploads/<?= urlencode($row['foto_bukti']) ?>"
                                             style="height:80px;border-radius:8px;border:1px solid var(--glass-border)" alt="foto">
                                    </a>
                                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                        <?= htmlspecialchars($row['foto_bukti']) ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div style="font-size:13px;color:var(--text-muted);margin-bottom:8px"><?= htmlspecialchars($row['foto_bukti']) ?></div>
                            <?php endif; ?>
                            <label class="form-label" style="margin-top:8px">Upload Foto Baru (opsional)</label>
                            <input type="file" name="foto_bukti" class="form-control"
                                   accept=".jpg,.jpeg,.png">
                            <small style="color:var(--text-muted);font-size:12px;margin-top:4px;display:block">
                                Biarkan kosong jika tidak ingin mengganti foto. Format: JPG, JPEG, PNG. Maks: 5 MB.
                            </small>
                        </div>
                        <div style="display:flex;gap:12px;margin-top:8px">
                            <button type="submit" class="btn btn-primary" style="width:auto;flex:1">
                                Simpan Perubahan
                            </button>
                            <a href="<?= BASE_URL ?>/?page=monitoring"
                               class="btn btn-secondary" style="width:auto;flex:1;text-align:center">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>