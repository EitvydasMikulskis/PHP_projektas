<?php
require_once __DIR__ . '/bootstrap.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $userModel->login(trim($_POST['username']), $_POST['password']);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['master_key'] = $user['master_key'];
        redirect('index.php');
    }

    $error = 'Neteisingas vartotojo vardas arba slaptažodis.';
}
?>
<!doctype html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Prisijungimas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Prisijungimas</h1>
    <nav><a href="register.php">Registruotis</a></nav>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label>Vartotojo vardas</label>
        <input name="username" required>
        <label>Puslapio slaptažodis</label>
        <input type="password" name="password" required>
        <button type="submit">Prisijungti</button>
    </form>
</div>
</body>
</html>
