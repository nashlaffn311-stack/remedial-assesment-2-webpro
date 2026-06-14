<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – SmartFlood Sensor</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/css/auth-bg.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-bg-overlay"></div>

    <div class="auth-card">
        <div class="auth-logo">SF</div>
        <h1 class="auth-title">SmartFlood Sensor</h1>
        <p class="auth-subtitle">Smart City Flood Monitoring System</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['logout'])): ?>
            <div class="alert alert-success">Anda berhasil logout.</div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/?page=login">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="Masukkan email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <div class="auth-link">
            Belum punya akun? <strong><a href="<?= BASE_URL ?>/?page=register">Register</a></strong>
        </div>
    </div>
</div>
</body>
</html>
