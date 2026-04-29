<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Raport Trasy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4 bg-light">
    <div class="container">
        <h2 class="mb-4">📊 Raport dla trasy: <?= esc($route->name) ?></h2>
        <!-- Przycisk eksportu CSV -->
<div class="mb-3">
    <a href="/routes/<?= $route->id ?>/export" class="btn btn-success">
        📥 Pobierz raport CSV
    </a>
</div>
        
        <!-- Karty ze statystykami -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Łączna pula punktów</div>
                    <div class="card-body">
                        <h1 class="card-title"><?= $stats->total_points ?? 0 ?> pkt</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Rozkład zadań według typu</div>
                    <div class="card-body">
                        <span class="badge bg-info me-2">QR: <?= $stats->count_qr ?? 0 ?></span>
                        <span class="badge bg-warning me-2">Quiz: <?= $stats->count_quiz ?? 0 ?></span>
                        <span class="badge bg-success me-2">Foto: <?= $stats->count_photo ?? 0 ?></span>
                        <span class="badge bg-danger">GPS: <?= $stats->count_gps ?? 0 ?></span>
                        <hr>
                        <small class="text-muted">Łącznie zadań: <?= $stats->total_tasks ?? 0 ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela punktów rankingowych -->
        <h4>🏆 Ranking punktów według miejsc (Checkpoints)</h4>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Miejsce</th>
                    <th>Nazwa punktu</th>
                    <th>Suma punktów zadań</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank = 1; foreach($pointsRanked as $p): ?>
                    <tr>
                        <td>#<?= $rank++ ?></td>
                        <td><?= esc($p->checkpoint_name) ?></td>
                        <td><strong><?= $p->checkpoint_sum_points ?? 0 ?> pkt</strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="/dashboard" class="btn btn-secondary mt-3">← Powrót</a>
    </div>
</body></html>