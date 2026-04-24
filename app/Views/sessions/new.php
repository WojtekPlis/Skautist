<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Nowa sesja gry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2>Utwórz sesję gry</h2>
    <?php if(session('errors')): ?><div class="alert alert-danger"><?= implode('<br>', session('errors')) ?></div><?php endif; ?>
    <form method="post" action="/sessions" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6"><input name="name" class="form-control" placeholder="Nazwa sesji" value="<?= old('name') ?>" required></div>
        <div class="col-md-3">
            <select name="route_id" class="form-select" required>
                <option value="">Wybierz trasę</option>
                <?php foreach($routes as $r): ?><option value="<?= $r['id'] ?>" <?= old('route_id')==$r['id']?'selected':'' ?>><?= esc($r['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="deck_id" class="form-select" required>
                <option value="">Wybierz talię</option>
                <?php foreach($decks as $d): ?><option value="<?= $d['id'] ?>" <?= old('deck_id')==$d['id']?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="cards_count" class="form-control" placeholder="Liczba kart" value="<?= old('cards_count', 5) ?>" required></div>
        <div class="col-md-3"><input type="datetime-local" name="start_date" class="form-control" value="<?= old('start_date') ?>" required></div>
        <div class="col-md-6"><button class="btn btn-success w-100">Utwórz sesję</button></div>
    </form>
    <a href="/dashboard" class="btn btn-secondary mt-3">← Dashboard</a>
</body></html>