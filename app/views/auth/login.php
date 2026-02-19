<?php require_once __DIR__ . '/../../../config/app.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Login - AutoMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border-radius: 15px; overflow: hidden; }
    </style>
</head>
<body>
    <div class="card login-card shadow">
        <div class="card-header bg-primary text-white text-center py-4"><h3>AutoMax Login</h3></div>
        <div class="card-body p-4">
            <?php if(!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <form method="POST" action="<?= url('login') ?>">
                <div class="mb-3"><label class="form-label">Usuario</label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-4"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Iniciar Sesión</button>
            </form>
        </div>
    </div>
</body>
</html>