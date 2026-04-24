<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Upload</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2>Wyślij zdjęcie</h2>
    <?php if(session('error')): ?><div class="alert alert-danger"><?= session('error') ?></div><?php endif; ?>
    <?php if(session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif; ?>
    
    <!-- 🔑 TO JEST KLUCZOWE: enctype="multipart/form-data" -->
<form method="post" action="/photos/upload" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-3">
        <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png" required>
    </div>
    <button type="submit" class="btn btn-primary">Wyślij do moderacji</button>
</form>
    <a href="/photos/moderate" class="btn btn-secondary mt-3">Moderacja</a>
</body></html>