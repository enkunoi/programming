# Лабораторна робота №8: Завантаження файлів

## Код обробника файлових завантажень (`create.php`)

```php
$maxFileSize = 2 * 1024 * 1024; // 2 МБ
$allowedExtensions = ['jpg', 'jpeg', 'png'];$uploadDir = __DIR__ . '/uploads';

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {$errors[] = "Оберіть файл зображення (JPG або PNG).";
} elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Помилка завантаження файлу (код " . (int) $_FILES['avatar']['error'] . ").";
} else {
    $fileName = (string)$_FILES['avatar']['name'];
    $fileTmp = (string)$_FILES['avatar']['tmp_name'];
    $fileSize = (int)$_FILES['avatar']['size'];
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileSize > $maxFileSize) {$errors[] = "Файл завеликий! Максимум 2 МБ.";
    }

    if (!in_array($extension, $allowedExtensions, true)) {$errors[] = "Недопустимий формат файлу! Дозволені лише JPG та PNG.";
    }

    if (empty($errors)) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($fileName));$targetPath = $uploadDir . '/' .$safeName;

        if (move_uploaded_file($fileTmp,$targetPath)) {
            $uploadedPath = 'uploads/' .$safeName;
        } else {
            $errors[] = "Не вдалося перемістити файл у папку uploads.";
        }
    }
}

Відповіді на контрольні запитання
enctype="multipart/form-data" — кодування HTTP-запиту, яке дозволяє передавати бінарні дані (файли) разом із текстовими полями форми. Без нього браузер не відправить вміст файлу, а передасть лише його назву як звичайний текст.

У масиві $_FILES['avatar'] завжди присутні ключі name, full_path, type, tmp_name, error, size. Ключ tmp_name містить шлях до тимчасового файлу на сервері, куди PHP зберіг завантажені дані до завершення запиту.

Файли спочатку потрапляють у тимчасову директорію ОС, щоб сервер міг безпечно прийняти потік, перевірити квоти/помилки та не засмічувати публічну папку незавершеними або шкідливими завантаженнями до моменту підтвердження скриптом.

move_uploaded_file() переміщує файл лише за умови, що він справді був завантажений через HTTP POST. Звичайний copy() не перевіряє походження файлу, тому при помилках або неправильній логіці може скопіювати чужий локальний файл у публічну директорію.

Дозвіл завантажувати будь-які файли без перевірки розширення та MIME-типу відкриває шлях до RCE (завантаження .php-шелів), XSS (через .html/.svg), підміни контенту та вичерпання дискового простору.