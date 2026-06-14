<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – SmartFlood Sensor</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/auth-bg.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-bg-overlay"></div>

    <div class="auth-card">
        <div class="auth-logo">SF</div>
        <h1 class="auth-title">Register Account</h1>
        <p class="auth-subtitle">Smart City Flood Monitoring System</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/?page=register">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control"
                       placeholder="Masukkan nama lengkap"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="Masukkan email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Minimal 6 karakter" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>

        <div class="auth-link">
            Sudah punya akun? <strong><a href="<?= BASE_URL ?>/?page=login">Login</a></strong>
        </div>
    </div>
</div>
</body>
</html>
