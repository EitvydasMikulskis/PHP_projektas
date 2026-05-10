<?php
require_once __DIR__ . '/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['master_key'])) {
    redirect('login.php');
}

$error = '';
$generatedPassword = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($_POST['action'] === 'generate_counts') {
            $generatedPassword = $generator->generateByCounts(
                (int) $_POST['lower_count'],
                (int) $_POST['upper_count'],
                (int) $_POST['number_count'],
                (int) $_POST['special_count']
            );
        }

        if ($_POST['action'] === 'generate_percentages') {
            $generatedPassword = $generator->generateByPercentages(
                (int) $_POST['length'],
                (int) $_POST['lower_pct'],
                (int) $_POST['upper_pct'],
                (int) $_POST['number_pct'],
                (int) $_POST['special_pct']
            );
        }

        if ($_POST['action'] === 'save') {
            $entryModel->create(
                (int) $_SESSION['user_id'],
                trim($_POST['title']),
                $_POST['entry_password'],
                $_SESSION['master_key']
            );
            redirect('index.php');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$entries = $entryModel->allForUser((int) $_SESSION['user_id'], $_SESSION['master_key']);
?>
<!doctype html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Slaptažodžių saugykla</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Slaptažodžių generatorius ir saugykla</h1>
    <nav>
        <span>Prisijungęs: <?= e($_SESSION['username']) ?></span>
        <a href="logout.php">Atsijungti</a>
    </nav>

    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

    <h2>Generuoti pagal kiekius</h2>
    <form method="post">
        <input type="hidden" name="action" value="generate_counts">
        <div class="grid">
            <div><label>Mažosios</label><input type="number" name="lower_count" min="0" value="2"></div>
            <div><label>Didžiosios</label><input type="number" name="upper_count" min="0" value="3"></div>
            <div><label>Skaičiai</label><input type="number" name="number_count" min="0" value="2"></div>
            <div><label>Spec. simboliai</label><input type="number" name="special_count" min="0" value="2"></div>
        </div>
        <button type="submit">Generuoti</button>
    </form>

    <h2>Generuoti pagal procentus</h2>
    <form method="post">
        <input type="hidden" name="action" value="generate_percentages">
        <label>Slaptažodžio ilgis</label>
        <input type="number" name="length" min="1" value="12">
        <div class="grid">
            <div><label>Mažosios %</label><input type="number" name="lower_pct" min="0" max="100" value="25"></div>
            <div><label>Didžiosios %</label><input type="number" name="upper_pct" min="0" max="100" value="25"></div>
            <div><label>Skaičiai %</label><input type="number" name="number_pct" min="0" max="100" value="25"></div>
            <div><label>Spec. simboliai %</label><input type="number" name="special_pct" min="0" max="100" value="25"></div>
        </div>
        <button type="submit">Generuoti</button>
    </form>

    <?php if ($generatedPassword): ?>
        <p class="success">Sugeneruotas slaptažodis: <strong><?= e($generatedPassword) ?></strong></p>
    <?php endif; ?>

    <h2>Išsaugoti slaptažodį</h2>
    <form method="post">
        <input type="hidden" name="action" value="save">
        <label>Svetainės ar programos pavadinimas</label>
        <input name="title" required placeholder="Pvz., Gmail, Facebook">
        <label>Norimas arba sugeneruotas slaptažodis</label>
        <input name="entry_password" required value="<?= e($generatedPassword) ?>">
        <button type="submit">Išsaugoti</button>
    </form>

    <h2>Mano slaptažodžių įrašai</h2>
    <table>
        <thead>
        <tr>
            <th>Pavadinimas</th>
            <th>Slaptažodis</th>
            <th>Data ir laikas</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($entries as $entry): ?>
            <tr>
                <td><?= e($entry['title']) ?></td>
                <td><?= e($entry['password']) ?></td>
                <td><?= e($entry['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
