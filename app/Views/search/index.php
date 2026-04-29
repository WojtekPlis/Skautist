<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8"><title>Wyszukiwanie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container" style="max-width: 800px;">
        <h2 class="mb-4">🔍 Wyszukiwanie w systemie</h2>
        
        <!-- Formularz wyszukiwania -->
        <form method="get" class="input-group mb-4">
            <input type="text" name="q" class="form-control" placeholder="Wpisz frazę (nazwa trasy, opis, tytuł karty...)" 
                   value="<?= esc($phrase) ?>" autofocus>
            <button class="btn btn-primary" type="submit">Szukaj</button>
        </form>

        <?php if (!empty($results)): ?>
            <p class="text-muted mb-3">Znaleziono <?= $pager->getDetails()['total'] ?> wynik(ów)</p>
            
            <div class="list-group">
                <?php foreach ($results as $item): ?>
                    <div class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <h6 class="mb-1">
                                <?= $item['title'] ?>
                                <span class="badge bg-<?= $item['type'] === 'route' ? 'primary' : 'success' ?> ms-2">
                                    <?= $item['type'] === 'route' ? '️ Trasa' : ' Karta' ?>
                                </span>
                            </h6>
                            <small class="text-muted"><?= date('d.m.Y', strtotime($item['created_at'])) ?></small>
                        </div>
                        <p class="mb-1 text-muted small"><?= $item['content'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Paginacja -->
            <div class="mt-4 d-flex justify-content-center">
                <?= $pager->links() ?>
            </div>
        <?php elseif ($phrase !== ''): ?>
            <div class="alert alert-info text-center">
                Brak wyników dla frazy: <strong><?= esc($phrase) ?></strong>
            </div>
        <?php endif; ?>

        <a href="/dashboard" class="btn btn-secondary mt-3">← Powrót do Dashboardu</a>
    </div>
</body></html>