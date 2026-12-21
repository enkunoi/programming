<?php
session_start();

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
session_start();

if (!isset($_SESSION['is_logged_in']) \vert{}\vert{}$_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
<?php
$errors = [];
$title = '';
$description = '';
$priority = 'Medium';
$uploadedPath = null;
$debugPostDump = null;
$debugFilesDump = null;

$maxFileSize = 2 * 1024 * 1024; // 2 МБ
$allowedExtensions = ['jpg', 'jpeg', 'png'];
$uploadDir = __DIR__ . '/uploads';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawTitle = (string) ($_POST['title'] ?? '');
    $rawDescription = (string) ($_POST['description'] ?? '');
    $rawPriority = (string) ($_POST['priority'] ?? 'Medium');

    $title = htmlspecialchars(trim($rawTitle), ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars(trim($rawDescription), ENT_QUOTES, 'UTF-8');

    $allowedPriorities = ['Low', 'Medium', 'High'];
    $priority = in_array($rawPriority, $allowedPriorities, true) ? $rawPriority : 'Medium';

    if (empty($title)) {
        $errors[] = "Назва є обов'язковою для заповнення!";
    }

    if (empty($description)) {
        $errors[] = "Опис є обов'язковою для заповнення!";
    }

    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Оберіть файл зображення (JPG або PNG).";
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Помилка завантаження файлу (код " . (int) $_FILES['avatar']['error'] . ").";
    } else {
        $fileName = (string) $_FILES['avatar']['name'];
        $fileTmp = (string) $_FILES['avatar']['tmp_name'];
        $fileSize = (int) $_FILES['avatar']['size'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileSize > $maxFileSize) {
            $errors[] = "Файл завеликий! Максимум 2 МБ.";
        }

        if (!in_array($extension, $allowedExtensions, true)) {
            $errors[] = "Недопустимий формат файлу! Дозволені лише JPG та PNG.";
        }

        if (empty($errors)) {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($fileName));
            $targetPath = $uploadDir . '/' . $safeName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $uploadedPath = 'uploads/' . $safeName;
            } else {
                $errors[] = "Не вдалося перемістити файл у папку uploads.";
            }
        }
    }

    ob_start();
    var_dump($_POST);
    $debugPostDump = ob_get_clean();

    ob_start();
    var_dump($_FILES);
    $debugFilesDump = ob_get_clean();
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    ob_start();
    var_dump($_GET);
    $debugPostDump = ob_get_clean();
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
    <style>
        .alert {
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 6px;
        }
        .alert-danger {
            background-color: #fde8e8;
            color: #9b1c1c;
            border: 1px solid #f8b4b4;
        }
        .alert-success {
            background-color: #def7ec;
            color: #03543f;
            border: 1px solid #84e1bc;
        }
    </style>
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
                <div class="alert alert-danger" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif ($uploadedPath !== null): ?>
                <div class="alert alert-success">
                    Файл успішно завантажено: <code><?= htmlspecialchars($uploadedPath, ENT_QUOTES, 'UTF-8') ?></code>
                </div>
            <?php endif; ?>

            <?php if ($debugPostDump !== null): ?>
                <pre><?= htmlspecialchars($debugPostDump, ENT_QUOTES, 'UTF-8') ?></pre>
            <?php endif; ?>

            <?php if ($debugFilesDump !== null): ?>
                <pre><?= htmlspecialchars($debugFilesDump, ENT_QUOTES, 'UTF-8') ?></pre>
            <?php endif; ?>

            <form action="create.php" method="POST" enctype="multipart/form-data">
                <div>
                    <label for="title">Назва завдання</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?= $title ?? '' ?>"
                    >
                </div>

                <div>
                    <label for="description">Опис завдання</label>
                    <textarea id="description" name="description" rows="4"><?= $description ?? '' ?></textarea>
                </div>

                <div>
                    <label for="priority">Пріоритет</label>
                    <select id="priority" name="priority">
                        <option value="Low" <?= $priority === 'Low' ? 'selected' : '' ?>>Low</option>
                        <option value="Medium" <?= $priority === 'Medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="High" <?= $priority === 'High' ? 'selected' : '' ?>>High</option>
                    </select>
                </div>

                <div>
                    <label for="avatar">Зображення / аватар (JPG, PNG, до 2 МБ)</label>
                    <input type="file" id="avatar" name="avatar" accept="image/png, image/jpeg">
                </div>

                <button type="submit">Зберегти</button>
            </form>
        </section>
    </main>
</body>
</html>