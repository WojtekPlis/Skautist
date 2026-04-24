<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Karty: <?= esc($deck['name']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h3>Karty w talii: <?= esc($deck['name']) ?></h3>
    <?php if(session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif; ?>
    <form method="post" action="/decks/<?= $deck['id'] ?>/cards" class="row g-2 mb-3">
        <?= csrf_field() ?>
        <div class="col"><input name="title" class="form-control" placeholder="Tytuł" value="<?= old('title') ?>" required></div>
        <div class="col"><textarea name="content" class="form-control" placeholder="Treść"><?= old('content') ?></textarea></div>
        <div class="col-auto"><input type="number" name="duration_seconds" class="form-control" placeholder="Czas (s)" value="<?= old('duration_seconds', 60) ?>" required></div>
        <div class="col-auto"><button class="btn btn-success">Dodaj kartę</button></div>
    </form>
    <table class="table">
        <tr><th>Tytuł</th><th>Czas</th><th>Akcje</th></tr>
        <?php foreach($cards as $c): ?>
            <tr>
                <td><?= esc($c['title']) ?></td>
                <td><?= $c['duration_seconds'] ?>s</td>
                <td>
                    <form method="post" action="/cards/<?= $c['id'] ?>/delete" style="display:inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno usunąć?')">🗑️ Usuń</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="/decks" class="btn btn-secondary">← Talie</a>
</body></html>