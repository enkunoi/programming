<?php

declare(strict_types=1);

require_once __DIR__ . '/Task.php';
require_once __DIR__ . '/TaskStorageInterface.php';
require_once __DIR__ . '/Exceptions.php';

class TaskRepository implements TaskStorageInterface
{

    private array $tasks = [];

    public function __construct(private string $storageFile)
    {
        $this->load();
    }


    public function findAll(): array
    {
        return $this->tasks;
    }

    public function findById(int $id): ?Task
    {
        foreach ($this->tasks as $task) {
            if ($task->getId() === $id) {
                return $task;
            }
        }

        return null;
    }

    public function add(string $title, ?string $deadline = null): Task
    {
        $errors = [];
        $cleanTitle = trim($title);

        if ($cleanTitle === '') {
            $errors[] = 'Назва завдання є обов\'язковою для заповнення.';
        } elseif (mb_strlen($cleanTitle, 'UTF-8') < 3) {
            $errors[] = 'Назва завдання повинна містити щонайменше 3 символи.';
        }

        $cleanDeadline = null;
        if ($deadline !== null && trim($deadline) !== '') {
            $cleanDeadline = trim($deadline);
            if (strtotime($cleanDeadline) === false) {
                $errors[] = 'Вказано некоректну дату дедлайну.';
            }
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }

        $task = new Task(
            id: $this->generateNextId(),
            title: $cleanTitle,
            isCompleted: false,
            deadline: $cleanDeadline,
        );

        $this->tasks[] = $task;
        $this->save();

        return $task;
    }

    public function complete(int $id): bool
    {
        $task = $this->findById($id);
        if ($task === null) {
            throw new TaskNotFoundException($id);
        }

        $task->complete();
        $this->save();

        return true;
    }

    public function delete(int $id): bool
    {
        foreach ($this->tasks as $key => $task) {
            if ($task->getId() === $id) {
                unset($this->tasks[$key]);
                $this->tasks = array_values($this->tasks);
                $this->save();

                return true;
            }
        }

        throw new TaskNotFoundException($id);
    }

    public function countCompleted(): int
    {
        return count(array_filter($this->tasks, fn(Task $t): bool => $t->isCompleted()));
    }

    public function countOverdue(): int
    {
        return count(array_filter($this->tasks, fn(Task $t): bool => $t->isOverdue()));
    }

    private function generateNextId(): int
    {
        if (empty($this->tasks)) {
            return 1;
        }

        return max(array_map(fn(Task $t): int => $t->getId(), $this->tasks)) + 1;
    }

    private function load(): void
    {
        if (!file_exists($this->storageFile)) {
            $this->tasks = [];
            return;
        }

        $json = file_get_contents($this->storageFile);
        if ($json === false) {
            throw new TaskManagerException('Не вдалося прочитати файл сховища завдань.');
        }

        $data = json_decode($json, true);
        if (!is_array($data)) {
            $this->tasks = [];
            return;
        }

        $this->tasks = array_map(fn(array $item): Task => Task::fromArray($item), $data);
    }

    private function save(): void
    {
        $data = array_map(fn(Task $t): array => $t->toArray(), $this->tasks);
        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($encoded === false || file_put_contents($this->storageFile, $encoded) === false) {
            throw new TaskManagerException('Не вдалося зберегти завдання у файл сховища.');
        }
    }
}