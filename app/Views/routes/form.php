<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= isset($route) ? 'Edytuj trasę' : 'Dodaj trasę' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- 🔐 BEZPIECZEŃSTWO: Nagłówek chroni przed atakami MIME-sniffing (przeglądarka nie zgaduje typu pliku) -->
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
</head>
<body class="p-4">
    <h2><?= isset($route) ? 'Edytuj trasę' : 'Dodaj nową trasę' ?></h2>

    <?php if(session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
            <?php foreach(session('errors') as $err): ?>
                <!-- 🔐 XSS PROTECTION: esc() neutralizuje złośliwy kod HTML/JS w komunikatach błędów -->
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- 🔐 CSRF PROTECTION: Formularz POST chroniony tokenem weryfikowanym po stronie serwera -->
    <form method="post" action="<?= isset($route) ? '/routes/' . $route['id'] : '/routes' ?>">
        <?= csrf_field() ?> <!-- 🔐 Automatycznie generuje i weryfikuje token sesji -->

        <div class="mb-3">
            <label class="form-label">Nazwa trasy *</label>
            <!-- 🔐 XSS + UX: esc() chroni przed XSS, old() zachowuje dane po błędzie walidacji -->
            <input type="text" name="name" class="form-control"
                   value="<?= esc(old('name', $route['name'] ?? '')) ?>"
                   placeholder="np. Rajd Mazurski" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Opis</label>
            <!-- 🔐 ESC w textarea: zapobiega wstrzyknięciu skryptów przez pole tekstowe -->
            <textarea name="description" class="form-control" rows="3"
                      placeholder="Krótki opis trasy..."><?= esc(old('description', $route['description'] ?? '')) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" <?= old('status', $route['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Szkic</option>
                <option value="active" <?= old('status', $route['status'] ?? '') === 'active' ? 'selected' : '' ?>>Aktywna</option>
                <option value="archived" <?= old('status', $route['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archiwalna</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Zapisz</button>
        <a href="/routes" class="btn btn-secondary">Anuluj</a>
    </form>
</body>
</html>