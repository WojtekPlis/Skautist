<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title><?= $route ? 'Edycja' : 'Nowa' ?> trasy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2><?= $route ? 'Edytuj trasę' : 'Dodaj trasę' ?></h2>
    <?php if(session('errors')): ?><div class="alert alert-danger"><?= implode('<br>', session('errors')) ?></div><?php endif; ?>
    <form method="post" action="<?= $route ? "/routes/{$route['id']}" : '/routes' ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label>Nazwa</label><input type="text" name="name" class="form-control" value="<?= old('name', $route['name'] ?? '') ?>" required></div>
        <div class="mb-3"><label>Opis</label><textarea name="description" class="form-control"><?= old('description', $route['description'] ?? '') ?></textarea></div>
        <div class="mb-3"><label>Status</label>
            <select name="status" class="form-select">
                <?php foreach($statuses as $s): ?><option value="<?= $s ?>" <?= (old('status', $route['status'] ?? 'draft') == $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Zapisz</button> <a href="/routes" class="btn btn-secondary">Anuluj</a>
    </form>
</body></html>