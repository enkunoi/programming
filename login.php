<?php
session_start();

if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = null;
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === 'admin' && $password === '12345') {
        session_regenerate_id(true);
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_name'] = 'Адміністратор';
        header('Location: index.php');
        exit;
    }

    $error = 'Невірний логін або пароль!';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід — TechShop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form.css">
    <style>
        .alert-danger {
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 6px;
            background-color: #fde8e8;
            color: #9b1c1c;
            border: 1px solid #f8b4b4;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1 class="logo">TechShop</h1>
        <nav class="main-nav">
            <ul class="nav-list">
                <li><a href="index.php" class="btn-cart">На головну</a></li>
            </ul>
        </nav>
    </header>

    <main class="page-layout">
        <section class="products-content">
            <h2>Вхід у систему</h2>

            <?php if ($error !== null): ?>
                <div class="alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div>
                    <label for="username">Логін</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div>
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit">Увійти</button>
            </form>
        </section>
    </main>
</body>
</html>