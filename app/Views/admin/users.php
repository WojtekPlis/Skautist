<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Panel Admina - Użytkownicy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h2>👑 Panel Admina: Lista wszystkich użytkowników</h2>
    <a href="/dashboard" class="btn btn-secondary mb-3">← Powrót do Dashboardu</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Rola</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td>
                        <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td>
                        <!-- Tu można dodać przyciski edycji/usuwania dla admina -->
                        <button class="btn btn-sm btn-outline-info">Edytuj</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body></html>