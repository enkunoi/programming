# Лабораторна робота №10: Вступ до ООП у PHP (Task та TaskRepository)

## Код класів та опис методів

### `Task.php`

```php
<?php

declare(strict_types=1);

class Task
{
    public function __construct(
        public readonly int $id,
        private string $title,
        private bool $isCompleted = false,
        private ?string $deadline = null,
    ) {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Назва завдання не може бути порожньою.');
        }
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function isCompleted(): bool { return $this->isCompleted; }
    public function getDeadline(): ?string { return $this->deadline; }

    public function isOverdue(): bool
    {
        if ($this->isCompleted \vert{}\vert{}$this->deadline === null) {
            return false;
        }
        $timestamp = strtotime($this->deadline);
        return $timestamp !== false &&$timestamp < time();
    }

    public function complete(): void { $this->isCompleted = true; }

    public function getStatusLabel(): string
    {
        if ($this->isCompleted) return 'Виконано';
        if ($this->isOverdue()) return 'Прострочено';
        return 'В процесі';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'isCompleted' => $this->isCompleted,
            'deadline' => $this->deadline,
        ];
    }

    public static function fromArray(array $data): self
    {
        $deadline = isset($data['deadline']) &&$data['deadline'] !== ''
            ? (string) $data['deadline']
            : null;

        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            isCompleted: (bool) ($data['isCompleted'] ?? false),
            deadline: $deadline,
        );
    }
}

Відповіді на контрольні запитання
Клас vs масив: Клас — це шаблон, який об'єднує дані (властивості) та поведінку (методи) з контролем доступу і типів. Об'єкт Task зручніший за масив, бо захищає від помилок у назвах ключів, гарантує типи та інкапсулює логіку (isOverdue(), complete(), getStatusLabel()).

private-властивості: Обмежують пряму зміну властивостей ззовні класу, щоб не порушити інваріанти (наприклад, порожня назва). Зовнішній код читає їх через геттери (getTitle(), isCompleted(), getDeadline()).

public readonly int $id: Поле можна прочитати ззовні, але не можна змінити після створення об'єкта. id має бути readonly, щоб ідентифікатор запису залишався незмінним, а $isCompleted змінюється через complete().

Task::fromArray() як static: На момент створення об'єкта з масиву екземпляра Task ще не існує, тому метод викликається напряму від класу та повертає новий self.

Ланцюжок збереження при $repo->add(...): Репозиторій генерує новий id → створює new Task(...) (з валідацією в конструкторі) → додає в $this->tasks → викликає save() → перетворює об'єкти через toArray() → кодує в JSON (json_encode) і записує у tasks.json (file_put_contents).