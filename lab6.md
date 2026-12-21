# Лабораторна робота №6: HTML-форма «Створити завдання»

## Фрагмент форми (`create.php`)

```html
<form action="create.php" method="POST">
    <div>
        <label for="title">Назва завдання</label>
        <input type="text" id="title" name="title">
    </div>
    <div>
        <label for="description">Опис завдання</label>
        <textarea id="description" name="description" rows="4"></textarea>
    </div>
    <div>
        <label for="priority">Пріоритет</label>
        <select id="priority" name="priority">
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>
    </div>
    <button type="submit">Зберегти</button>
</form>

Відповіді на контрольні запитання
Три ключові відмінності між GET та POST:

Місце передачі даних: GET додає параметри у query-рядок URL (?title=...), POST передає їх у тілі HTTP-запиту.

Обмеження та безпека: GET має обмеження довжини URL і осідає в історії/логах браузера, POST не світить дані в адресному рядку та підходить для великих обсягів і змін стану.

Ідемпотентність: GET призначений для читання/фільтрації, POST — для створення або зміни даних.

GET прийнятний для пошуку, фільтрів, пагінації та посилань, якими зручно ділитися. Паролі через GET передавати не можна, бо вони залишаться в історії браузера, кеші проксі та серверних логах.

Атрибут action задає URL-адресу скрипта, який має обробити дані форми після відправки (у нашому випадку create.php обробляє сам себе).

PHP зіставляє дані форми з ключами $_POST (або $_GET) за атрибутом name кожного поля (input, textarea, select).

var_dump() виводить тип, довжину та значення змінної, а <pre> зберігає форматування та відступи в браузері. У Production цей код для реальних клієнтів не використовується, щоб не витікали внутрішні структури, шляхи й чутливі дані.