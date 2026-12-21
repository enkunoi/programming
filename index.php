<?php
$errors = [];
$old = [
    'title' => '',
    'description' => '',
    'priority' => 'Medium',
];

$debugDump = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['title'] = trim((string) ($_POST['title'] ?? ''));
    $old['description'] = trim((string) ($_POST['description'] ?? ''));
    $priority = (string) ($_POST['priority'] ?? 'Medium');
    $allowedPriorities = ['Low', 'Medium', 'High'];
    $old['priority'] = in_array($priority, $allowedPriorities, true) ? $priority : 'Medium';

    if ($old['title'] === '') {
        $errors[] = 'Вкажіть назву завдання.';
    }
    if ($old['description'] === '') {
        $errors[] = 'Вкажіть опис завдання.';
    }

    ob_start();
    var_dump($_POST);
    $debugDump = ob_get_clean();
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    ob_start();
    var_dump($_GET);
    $debugDump = ob_get_clean();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Створити завдання — TechShop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <header class="header">
        <h1 class="logo">TechShop</h1>
        <nav class="main-nav">
            <ul class="nav-list">
                <li><a href="index.php" class="btn-cart">Повернутись до списку</a></li>
            </ul>
        </nav>
    </header>

    <main class="page-layout">
        <section class="products-content">
            <h2>Створити завдання</h2>

            <?php if (!empty($errors)): ?>
                <div class="form-errors" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($debugDump !== null): ?>
                <pre><?= htmlspecialchars($debugDump) ?></pre>
            <?php endif; ?>

            <form action="create.php" method="POST">
                <div>
                    <label for="title">Назва завдання</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?= htmlspecialchars($old['title']) ?>"
                    >
                </div>

                <div>
                    <label for="description">Опис завдання</label>
                    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($old['description']) ?></textarea>
                </div>

                <div>
                    <label for="priority">Пріоритет</label>
                    <select id="priority" name="priority">
                        <option value="Low" <?= $old['priority'] === 'Low' ? 'selected' : '' ?>>Low</option>
                        <option value="Medium" <?= $old['priority'] === 'Medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="High" <?= $old['priority'] === 'High' ? 'selected' : '' ?>>High</option>
                    </select>
                </div>

                <button type="submit">Зберегти</button>
            </form>
        </section>
    </main>
</body>
</html>