<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Moderacja zdjęć</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2>Moderacja zdjęć</h2>
    <div class="row">
        <?php foreach($photos as $p): ?>
            <div class="col-md-3 mb-3">
                <div class="card <?= $p['status']=='approved'?'border-success':($p['status']=='rejected'?'border-danger':'') ?>">
                    <img src="/uploads/<?= esc($p['filename']) ?>" class="card-img-top" style="height:150px;object-fit:cover">
                    <div class="card-body">
                        <p class="small"><?= esc($p['original_name']) ?></p>
                        <span class="badge bg-<?= $p['status']=='pending'?'warning':($p['status']=='approved'?'success':'danger') ?>"><?= $p['status'] ?></span>
                        <div class="mt-2">
                            <form method="post" action="/photos/<?= $p['id'] ?>/approve" style="display:inline"><?= csrf_field() ?><button class="btn btn-sm btn-success">Zatwierdź</button></form>
                            <form method="post" action="/photos/<?= $p['id'] ?>/reject" style="display:inline"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Odrzuć</button></form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="/dashboard" class="btn btn-secondary">← Dashboard</a>
</body></html>