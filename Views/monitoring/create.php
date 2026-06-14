<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Monitoring – SmartFlood Sensor</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
    <?php require_once BASE_PATH . '/Views/layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="topbar">
            <div>
                <div class="topbar-title">Tambah Monitoring</div>
                <div class="topbar-breadcrumb">Dashboard / Data Monitoring / Tambah</div>
            </div>
        </div>

        <div class="page-content">
            <div class="page-header">
                <div>
                    <div class="page-title">➕ Tambah Data Monitoring</div>
                    <div class="page-subtitle">Input data ketinggian air sungai baru</div>
                </div>
                <a href="<?= BASE_URL ?>/?page=monitoring" class="btn btn-secondary" style="width:auto">← Kembali</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card" style="max-width:720px">
                <div class="card-header">
                    <div class="card-title">📋 Form Data Monitoring</div>
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="<?= BASE_URL ?>/?page=monitoring&action=store"
                          enctype="multipart/form-data">

                        <div class="form-group">
                            <label class="form-label">Lokasi Sungai / Titik Pengukuran</label>
                            <input type="text" name="lokasi_sungai" class="form-control"
                                   placeholder="Contoh: Sungai Citarum, Sungai Cisangkuy"
                                   value="<?= htmlspecialchars($_POST['lokasi_sungai'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Waktu Pengukuran</label>
                            <input type="datetime-local" name="waktu_pengukuran" class="form-control"
                                   value="<?= htmlspecialchars($_POST['waktu_pengukuran'] ?? date('Y-m-d\TH:i')) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tinggi Air (cm)</label>
                            <input type="number" name="tinggi_air" class="form-control"
                                   placeholder="Masukkan tinggi air dalam cm"
                                   step="0.1" min="0"
                                   value="<?= htmlspecialchars($_POST['tinggi_air'] ?? '') ?>" required>
                            <small style="color:var(--text-muted);font-size:12px;margin-top:4px;display:block">
                                Status otomatis: 0–50cm = Aman | 51–100cm = Waspada | &gt;100cm = Bahaya
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi Kondisi Lapangan</label>
                            <textarea name="deskripsi" class="form-control" rows="4"
                                      placeholder="Jelaskan kondisi lapangan secara singkat..." required><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Foto Bukti Kondisi</label>
                            <input type="file" name="foto_bukti" class="form-control"
                                   accept=".jpg,.jpeg,.png" required>
                            <small style="color:var(--text-muted);font-size:12px;margin-top:4px;display:block">
                                Format: JPG, JPEG, PNG. Maks: 5 MB.
                            </small>
                        </div>

                        <div style="display:flex;gap:12px;margin-top:8px">
                            <button type="submit" class="btn btn-primary" style="width:auto;flex:1">
                                Simpan Data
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
