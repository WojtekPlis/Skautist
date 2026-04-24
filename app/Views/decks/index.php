<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Talie kart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2>Talie kart</h2>
    <?php if(session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif; ?>
    <form method="post" action="/decks" class="row g-2 mb-3">
        <?= csrf_field() ?>
        <div class="col"><input name="name" class="form-control" placeholder="Nazwa talii" value="<?= old('name') ?>" required></div>
        <div class="col"><input name="description" class="form-control" placeholder="Opis" value="<?= old('description') ?>"></div>
        <div class="col-auto"><button class="btn btn-success">Dodaj talię</button></div>
    </form>
    <table class="table table-striped">
        <tr><th>Nazwa</th><th>Liczba kart</th><th>Akcje</th></tr>
        <?php foreach($decks as $d): ?>
            <tr>
                <td><?= esc($d['name']) ?></td>
                <td><?= $d['cards_count'] ?></td>
                <td><a href="/decks/<?= $d['id'] ?>/cards" class="btn btn-sm btn-outline-primary">Zarządzaj kartami</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="/dashboard" class="btn btn-secondary">← Dashboard</a>
</body></html>