<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/csrf.php';

$token = csrfToken();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrfValid()) {
        http_response_code(403);
        exit('Недійсний CSRF-токен');
    }

    // Вихід із системи
    if (($_POST['action'] ?? '') === 'logout') {
        unset($_SESSION['role']);
        session_regenerate_id(true);
        csrfRotate();

        header('Location: students.php', true, 303);
        exit;
    }

    $password = $_POST['password'] ?? '';
    $hash = getenv('LAB8_TEACHER_PASSWORD_HASH');

    // Перевірка пароля викладача
    if (
        is_string($password) &&
        is_string($hash) &&
        $hash !== '' &&
        password_verify($password, $hash)
    ) {
        session_regenerate_id(true);

        $_SESSION['role'] = 'teacher';

        csrfRotate();

        header('Location: students.php', true, 303);
        exit;
    }

    http_response_code(401);
    $error = 'Неправильний пароль або не налаштовано доступ';
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід до системи</title>
</head>
<body>

<h1>Вхід викладача</h1>

<p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

<form method="POST" action="login.php">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

    <input type="password" name="password"
           placeholder="Пароль викладача" required>

    <button type="submit">Увійти</button>

</form>

<p><a href="students.php">Повернутися до списку</a></p>

</body>
</html>