<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Punkty: <?= esc($route['name']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<script>
document.getElementById('verification_type').addEventListener('change', function() {
    document.querySelectorAll('.dynamic-section').forEach(el => el.style.display = 'none');
    const target = document.getElementById('section-' + this.value);
    if (target) target.style.display = 'block';
});
</script>
<body class="p-4">
    <h2>Punkty trasy: <?= esc($route['name']) ?></h2>
    <ul class="list-group mb-3">
        <?php foreach($checkpoints as $cp): ?>
          <li class="list-group-item">
    <div class="d-flex justify-content-between align-items-start">
        <div style="flex:1">
            <strong>#<?= $cp['order_index'] ?> <?= esc($cp['name']) ?></strong>
            <?php if($cp['description']): ?><p class="text-muted small mb-1"><?= esc($cp['description']) ?></p><?php endif; ?>
            
            <!-- 👇 Lista zadań -->
            <?php if(!empty($cp['tasks'])): ?>
                <div class="mt-2 ps-3 border-start border-3 border-primary">
                    <?php foreach($cp['tasks'] as $task): ?>
                        <div class="mb-2">
                            <span class="badge bg-primary"><?= esc($task['name']) ?></span>
                            <span class="badge bg-secondary"><?= $task['points'] ?> pkt</span>
                            <span class="badge bg-info text-dark"><?= strtoupper($task['verification_type']) ?></span>
                            <?php if($task['verification_config'] && $task['verification_config'] !== '[]'): ?>
                                <details class="mt-1">
                                    <summary class="small text-muted" style="cursor:pointer">🔧 Konfiguracja (JSON)</summary>
                                    <pre class="bg-light p-2 rounded small mt-1"><?= esc($task['verification_config']) ?></pre>
                                </details>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Przyciski góra/dół -->
        <div class="btn-group ms-2">
            <form method="post" action="/checkpoints/<?= $cp['id'] ?>/move-up" style="display:inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" title="Przesuń w górę">⬆️</button></form>
            <form method="post" action="/checkpoints/<?= $cp['id'] ?>/move-down" style="display:inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" title="Przesuń w dół">⬇️</button></form>
        </div>
    </div>
</li>
        <?php endforeach; ?>
    </ul>
    <h5>Dodaj punkt</h5>
    <?php if(session('errors')): ?><div class="alert alert-danger"><?= implode('<br>', session('errors')) ?></div><?php endif; ?>
    <form method="post" action="/routes/<?= $route['id'] ?>/checkpoints" class="row g-2">
        <?= csrf_field() ?>
        <div class="col"><input name="name" class="form-control" placeholder="Nazwa punktu" required></div>
        <div class="col"><input name="description" class="form-control" placeholder="Opis"></div>
        <div class="col-auto"><button class="btn btn-success">Dodaj</button></div>
    </form>
    <a href="/routes" class="btn btn-secondary mt-3">← Trasy</a>
<hr>
<h5>Dodaj zadanie do punktu</h5>
<?php if(session('errors')): ?><div class="alert alert-danger"><?= implode('<br>', session('errors')) ?></div><?php endif; ?>
<?php if(session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif; ?>

<form method="post" action="/checkpoints/<?= $route['id'] ?>/tasks">
    <?= csrf_field() ?>
    <div class="row g-2 mb-2">
        <div class="col-md-3"><input name="name" class="form-control" placeholder="Nazwa zadania" value="<?= old('name') ?>" required></div>
        <div class="col-md-2"><input type="number" name="points" class="form-control" placeholder="Punkty" value="<?= old('points') ?>" required></div>
        <div class="col-md-3">
            <select name="verification_type" id="vtype" class="form-select" onchange="toggleTaskFields()">
                <option value="qr" <?= old('verification_type','qr')==='qr'?'selected':'' ?>>QR Code</option>
                <option value="quiz" <?= old('verification_type')==='quiz'?'selected':'' ?>>Quiz</option>
                <option value="photo" <?= old('verification_type')==='photo'?'selected':'' ?>>Zdjęcie</option>
                <option value="gps" <?= old('verification_type')==='gps'?'selected':'' ?>>GPS</option>
            </select>
        </div>
        <div class="col-md-4"><button type="submit" class="btn btn-success w-100">Dodaj zadanie</button></div>
    </div>

    <!-- Sekcje dynamiczne -->
    <div id="sec-quiz" class="task-sec" style="display:none">
        <div class="row g-2">
            <div class="col"><input name="quiz_question" class="form-control" placeholder="Pytanie" value="<?= old('quiz_question') ?>"></div>
            <div class="col"><input name="quiz_answer" class="form-control" placeholder="Odpowiedź" value="<?= old('quiz_answer') ?>"></div>
        </div>
    </div>

    <div id="sec-gps" class="task-sec" style="display:none">
        <div class="row g-2">
            <div class="col"><input type="number" step="any" name="gps_lat" class="form-control" placeholder="Szerokość (lat)" value="<?= old('gps_lat') ?>"></div>
            <div class="col"><input type="number" step="any" name="gps_lng" class="form-control" placeholder="Długość (lng)" value="<?= old('gps_lng') ?>"></div>
        </div>
    </div>
</form>

<script>
function toggleTaskFields() {
    const val = document.getElementById('vtype').value;
    document.querySelectorAll('.task-sec').forEach(el => el.style.display = 'none');
    if (val === 'quiz') document.getElementById('sec-quiz').style.display = 'block';
    if (val === 'gps') document.getElementById('sec-gps').style.display = 'block';
}
window.addEventListener('DOMContentLoaded', toggleTaskFields);
</script>
</body></html>