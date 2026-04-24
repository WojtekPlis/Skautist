<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8"><title>Trasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Lista tras</h2>
    <a href="/routes/new" class="btn btn-success mb-3">+ Dodaj trasę</a>
    <form method="get" class="row g-2 mb-3">
        <div class="col"><input type="text" name="name" class="form-control" value="<?= esc($filters['name']) ?>" placeholder="Nazwa"></div>
        <div class="col">
            <select name="status" class="form-select">
                <option value="">Wszystkie</option>
                <?php foreach(['draft','active','archived'] as $s): ?>
                    <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Filtruj</button></div>
    </form>
    <table class="table table-striped">
        <tr><th>Nazwa</th><th>Status</th><th>Akcje</th></tr>
        <?php foreach($routes as $r): ?>
            <tr>
                <td><?= esc($r['name']) ?></td>
                <td><span class="badge bg-<?= $r['status']=='active'?'success':($r['status']=='draft'?'warning':'secondary') ?>"><?= $r['status'] ?></span></td>
                <td><a href="/routes/<?= $r['id'] ?>/edit" class="btn btn-sm btn-outline-primary">Edytuj</a> <a href="/routes/<?= $r['id'] ?>/checkpoints" class="btn btn-sm btn-outline-info">Punkty</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="/dashboard" class="btn btn-secondary">← Dashboard</a> <a href="/logout" class="btn btn-danger">Wyloguj</a>
</body>
</html>