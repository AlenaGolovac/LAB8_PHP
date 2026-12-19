<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/csrf.php';

function e($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

try {
    $token = csrfToken();
    $isTeacher = ($_SESSION['role'] ?? '') === 'teacher';

    $pdo = new PDO(
        'mysql:host=localhost;port=3306;dbname='
            . (getenv('LAB8_DB_NAME') ?: 'students_db')
            . ';charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    $stmt = $pdo->query(
        'SELECT id, name, group_name, average_grade
         FROM students
         ORDER BY id'
    );

    $students = $stmt->fetchAll();

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Внутрішня помилка сервера');
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Облік студентів</title>
</head>
<body>

<h1>Система обліку студентів</h1>

<?php if ($isTeacher): ?>
    <p>Поточна роль: викладач</p>
    <form method="POST" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="logout">
        <button type="submit">Вийти</button>
    </form>
<?php else: ?>
    <p>Поточна роль: гість</p>
    <a href="login.php">Увійти як викладач</a>
<?php endif; ?>

<?php if ($isTeacher): ?>

<h2>Додавання студента</h2>

<form method="POST" action="api.php?resource=students">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

    <input type="text" name="name"
           placeholder="Ім'я студента" required>

    <input type="text" name="group_name"
           placeholder="Група" required>

    <input type="number" name="average_grade"
           placeholder="Середній бал"
           min="0" max="100" step="0.01" required>

    <button type="submit">Додати</button>
</form>

<h2>Масова зміна оцінок</h2>

<form method="POST"
      action="api.php?resource=students&action=bulk_grade"
      onsubmit="return confirm('Змінити оцінки всієї групи?')">

    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

    <input type="text" name="group_name"
           placeholder="Назва групи" required>

    <input type="number" name="average_grade"
           min="0" max="100" step="0.01" required>

    <button type="submit">Змінити оцінки групи</button>
</form>

<?php endif; ?>

<h2>Список студентів</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Ім'я студента</th>
        <th>Група</th>
        <th>Середній бал</th>
        <?php if ($isTeacher): ?>
            <th>Редагування</th>
            <th>Видалення</th>
        <?php endif; ?>
    </tr>

    <?php foreach ($students as $student): ?>
        <tr>
            <td><?= (int)$student['id'] ?></td>
            <td><?= e($student['name']) ?></td>
            <td><?= e($student['group_name']) ?></td>
            <td><?= e($student['average_grade']) ?></td>

            <?php if ($isTeacher): ?>
            <td>
                <form method="POST"
                      action="api.php?resource=students&action=update_grade">

                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

                    <input type="hidden" name="id"
                           value="<?= (int)$student['id'] ?>">

                    <input type="number"
                           name="average_grade"
                           value="<?= e($student['average_grade']) ?>"
                           min="0" max="100" step="0.01" required>

                    <button type="submit">Змінити</button>
                </form>
            </td>

            <td>
                <form method="POST"
                      action="api.php?resource=students&action=delete"
                      onsubmit="return confirm('Видалити студента?')">

                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

                    <input type="hidden" name="id"
                           value="<?= (int)$student['id'] ?>">

                    <button type="submit">Видалити</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>

</table>

<h2>Найкращий студент групи</h2>

<form method="POST"
      action="api.php?resource=students&action=top">

    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

    <input type="text" name="group_name"
           placeholder="Назва групи" required>

    <button type="submit">Знайти</button>
</form>

</body>
</html>