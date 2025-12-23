<?php 
require_once '../includes/config.php'; 
requireRole($pdo, ['admin']);

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Управление пользователями</h1>
        <table style="width: 100%; border-collapse: collapse; margin-top: 2rem;">
            <thead>
                <tr style="background: #f4f4f4;">
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th>Блокирован</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= sanitize($user['name']) ?></td>
                        <td><?= sanitize($user['email']) ?></td>
                        <td><?= ucfirst($user['role']) ?></td>
                        <td><?= $user['is_blocked'] ? 'Да' : 'Нет' ?></td>
                        <td>
                            <a href="?block=<?= $user['id'] ?>" class="btn btn-danger" style="padding: 0.2rem 0.5rem;">Блок</a>
                            <a href="?role=<?= $user['id'] ?>&new_role=admin" class="btn" style="padding: 0.2rem 0.5rem;">Admin</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
