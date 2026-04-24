<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh">
    <div class="card p-4 shadow" style="width:350px">
        <h4 class="mb-3">Logowanie</h4>
        <?php if(session('error')): ?><div class="alert alert-danger"><?= session('error') ?></div><?php endif; ?>
        <?php if(session('errors')): ?><div class="alert alert-danger"><?= implode('<br>', session('errors')) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3"><input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="Email" required></div>
            <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Hasło" required></div>
            <button type="submit" class="btn btn-primary w-100">Zaloguj</button>
        </form>
        <div class="mt-2 text-muted small">admin@skaut.pl / password123</div>
    </div>
</body>
</html>