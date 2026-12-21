<?php
$appName = "Task Manager";
$taskTitle = "Вивчити основи PHP та написати власні функції форматування";
$taskTimeEstimate = 3;
$isCompleted = true;
$isUrgent = false;

function formatTitle(string $text, int $maxLength = 20): string
{
    if (strlen($text) > $maxLength) {
        return substr($text, 0, $maxLength) . '...';
    }

    return $text;
}

function getCurrentGreeting(): string
{
    $hour = (int) date('H');

    if ($hour >= 6 && $hour <= 11) {
        return "Доброго ранку";
    }
    if ($hour >= 12 && $hour <= 17) {
        return "Добрий день";
    }
    if ($hour >= 18 && $hour <= 23) {
        return "Добрий вечір";
    }

    return "Доброї ночі";
}

function getCurrentDate(): string
{
    $months = [
        1 => 'січня', 2 => 'лютого', 3 => 'березня',
        4 => 'квітня', 5 => 'травня', 6 => 'червня',
        7 => 'липня', 8 => 'серпня', 9 => 'вересня',
        10 => 'жовтня', 11 => 'листопада', 12 => 'грудня',
    ];

    $day = date('j');
    $month = $months[(int) date('n')];
    $year = date('Y');

    return "{$day} {$month} {$year}";
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
	<meta charset="UTF-8">
	<title><?= htmlspecialchars($appName) ?></title>
	<style>
		.task-done {
			color: blue;
		}
		.task-pending {
			color: grey;
		}
	</style>
</head>
<body>
	<header>
		<h1><?= htmlspecialchars($appName) ?></h1>
		<p><?= getCurrentGreeting() ?>! Сьогодні <?= getCurrentDate() ?></p>
	</header>
	<main>
		<ul>
			<li class="<?= $isCompleted ? 'task-done' : 'task-pending' ?>">
				<?= htmlspecialchars(formatTitle($taskTitle)) ?>
				<?php if ($isCompleted): ?>
					<span>Виконано!</span>
				<?php else: ?>
					<span>В процесі...</span>
				<?php endif; ?>
			</li>
			<li><?= (int) $taskTimeEstimate ?> год</li>
		</ul>
	</main>
</body>
</html>