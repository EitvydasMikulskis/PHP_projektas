<?php
require_once __DIR__ . '/bootstrap.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $userModel->register(trim($_POST['username']), $_POST['password']);
        redirect('login.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Registracija</h1>
    <nav><a href="login.php">Prisijungti</a></nav>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label>Vartotojo vardas</label>
        <input name="username" required>
        <label>Puslapio slaptažodis</label>
        <input type="password" name="password" required minlength="8">
        <button type="submit">Registruotis</button>
    </form>
</div>
</body>
</html>
