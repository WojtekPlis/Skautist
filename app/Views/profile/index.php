<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Mój profil</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2>Mój profil</h2>
    <?php if(session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif; ?>
    <div class="card p-3 mb-3">
        <p><strong>Email:</strong> <?= esc($user['email']) ?></p>
        <p><strong>Token API:</strong> 
            <?php if($user['api_token']): ?>
                <code class="bg-light p-1"><?= esc($user['api_token']) ?></code>
            <?php else: ?>
                <span class="text-muted">Nie wygenerowano</span>
            <?php endif; ?>
        </p>
        <form method="post" action="/profile/regenerate">
            <?= csrf_field() ?>
            <button class="btn btn-warning">🔄 Regeneruj token</button>
        </form>
    </div>
    <a href="/dashboard" class="btn btn-secondary">← Dashboard</a>
</body></html>