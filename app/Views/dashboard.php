<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
    <h2>Dashboard organizatora</h2>
    <?php if (session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif; ?>
    <div class="row mt-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h5>Trasy</h5>
                <p class="display-6 mb-0"><?= $routesCount ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h5>Talie</h5>
                <p class="display-6 mb-0"><?= $decksCount ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h5>Aktywne sesje</h5>
                <p class="display-6 mb-0"><?= $sessionsCount ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center"><a href="/profile" class="btn btn-outline-dark w-100">👤 Mój profil</a></div>
        </div>
    </div>

    <h4>Nadchodzące sesje</h4>
    <table class="table table-hover">
        <tr>
            <th>Nazwa</th>
            <th>Trasa</th>
            <th>Start</th>
            <th>Karty</th>
        </tr>
        <?php if (empty($upcomingSessions)): ?><tr>
                <td colspan="4" class="text-muted">Brak zaplanowanych sesji</td>
            </tr><?php endif; ?>
        <?php foreach ($upcomingSessions as $s): ?>
            <tr>
                <td><?= esc($s['name']) ?></td>
                <td><?= esc($s['route_name']) ?></td>
                <td><?= date('d.m.Y H:i', strtotime($s['start_date'])) ?></td>
                <td><?= $s['cards_count'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="mt-3">
        <a href="/search" class="btn btn-info text-white">🔍 Wyszukaj</a>
        <a href="/routes" class="btn btn-primary">Trasy</a>
        <a href="/decks" class="btn btn-info text-white">Talie</a>
        <a href="/sessions/new" class="btn btn-success">+ Nowa sesja</a>
        <a href="/photos/moderate" class="btn btn-warning">📷 Moderacja zdjęć</a>
        <a href="/photos/upload" class="btn btn-success">+ Dodaj zdjęcie</a>
        <a href="/logout" class="btn btn-danger">Wyloguj</a>
    </div>
    <?php if(session()->get('role') === 'admin'): ?>
    <div class="alert alert-info">
        👑 Panel Admina: <a href="/admin/users">Zarządzaj użytkownikami</a> | 
        <a href="/admin/stats">Statystyki systemu</a>
    </div>
<?php endif; ?>
</body>

</html>