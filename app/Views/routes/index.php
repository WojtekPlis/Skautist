<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8"><title>Trasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Lista tras</h2>
    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?= session('success') ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?= session('error') ?></div>
    <?php endif; ?>
    
    <a href="/routes/new" class="btn btn-success mb-3">+ Dodaj trasę</a>
    
    <form method="get" class="row g-2 mb-3">
        <div class="col"><input type="text" name="name" class="form-control" value="<?= esc($filters['name'] ?? '') ?>" placeholder="Nazwa"></div>
        <div class="col">
            <select name="status" class="form-select">
                <option value="">Wszystkie</option>
                <?php foreach(['draft','active','archived'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Filtruj</button></div>
    </form>
    
    <table class="table table-striped">
        <thead><tr><th>Nazwa</th><th>Status</th><th>Akcje</th></tr></thead>
        <tbody>
        <?php foreach($routes as $r): ?>
            <tr>
                <td><?= esc($r['name']) ?></td>
                <td><span class="badge bg-<?= $r['status']=='active'?'success':($r['status']=='draft'?'warning':'secondary') ?>"><?= esc($r['status']) ?></span></td>
                <td>
                    <a href="/routes/<?= $r['id'] ?>/edit" class="btn btn-sm btn-outline-primary">Edytuj</a>
                    <a href="/routes/<?= $r['id'] ?>/checkpoints" class="btn btn-sm btn-outline-info">Punkty</a>
                    <a href="/routes/<?= $r['id'] ?>/report" class="btn btn-sm btn-outline-secondary">📊 Raport</a>
                    
                    <!-- 🔐 USUWANIE Z POTWIERDZENIEM (Zadanie 12) -->
                    <form method="post" action="/routes/<?= $r['id'] ?>/delete" style="display:inline" 
                          onsubmit="return confirm('Czy na pewno usunąć trasę «<?= esc($r['name']) ?>»?\n\nTa operacja usunie też wszystkie punkty i zadania!')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">🗑️ Usuń</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
    <a href="/dashboard" class="btn btn-secondary">← Dashboard</a>
    <a href="/logout" class="btn btn-danger">Wyloguj</a>
</body>
</html>