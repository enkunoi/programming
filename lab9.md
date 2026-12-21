# Лабораторна робота №9: Сторінка логіну (Сесії)

## Авторизація (`login.php`)

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === 'admin' &&$password === '12345') {
        session_regenerate_id(true);
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_name'] = 'Адміністратор';
        header('Location: index.php');
        exit;
    }

    $error = 'Невірний логін або пароль!';
}

Обмеження доступу (create.php)
PHP
session_start();

if (!isset($_SESSION['is_logged_in']) \vert{}\vert{}$_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

Відповіді на контрольні запитання
Stateless означає, що кожен HTTP-запит незалежний і сервер не зберігає пам'ять про попередні запити від того ж клієнта. Без додаткових механізмів сервер не може відрізнити повторний запит користувача від нового підключення.

Cookie зберігаються в браузері клієнта і щоразу відправляються на сервер із запитами; сесія ($_SESSION) зберігає дані на сервері, а клієнт отримує лише ідентифікатор доступу до них.

PHPSESSID — це cookie з ідентифікатором сесії. За ним PHP знаходить на сервері файл/запис сесії конкретного користувача та підвантажує його $_SESSION.

session_start() має бути до будь-якого виводу, бо надсилає HTTP-заголовок Set-Cookie: PHPSESSID=.... Якщо вивести HTML або навіть пробіл/BOM перед session_start(), заголовки вже підуть у відповідь і виникне помилка Cannot modify header information - headers already sent.

header('Location: ...') формує HTTP-редирект (302) на вказану адресу. exit (або die) потрібен обов'язково, щоб PHP негайно зупинив виконання скрипта і не віддав у відповідь прихований HTML або код, який мав би бути доступний лише після перевірки.