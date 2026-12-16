<?php
declare(strict_types=1);

// ================= БАЗОВЫЙ КЛАСС И НАСЛЕДНИКИ =================

abstract class User
{
    protected string $login;

    public function __construct(string $login)
    {
        $this->login = $login;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    // Метод, который переопределяют наследники (слайд 5)
    public function getRoleName(): string
    {
        return 'Пользователь';
    }

    public function getDisplayName(): string
    {
        return $this->login . ' [' . $this->getRoleName() . ']';
    }
}

class Student extends User
{
    private string $group;

    public function __construct(string $login, string $group)
    {
        parent::__construct($login);
        $this->group = $group;
    }

    public function getGroup(): string
    {
        return $this->group;
    }

    public function getRoleName(): string
    {
        return 'Студент';
    }
}

class Teacher extends User
{
    private string $subject;

    public function __construct(string $login, string $subject)
    {
        parent::__construct($login);
        $this->subject = $subject;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getRoleName(): string
    {
        return 'Преподаватель';
    }
}

// ================= ПРЕДМЕТНАЯ МОДЕЛЬ ЖУРНАЛА =================

class Grade
{
    private Student $student;
    private string $subject;
    private int $value;
    private bool $attended;

    public function __construct(Student $student, string $subject, int $value, bool $attended = true)
    {
        $this->student = $student;
        $this->subject = $subject;
        $this->setValue($value);
        $this->attended = $attended;
    }

    public function setValue(int $value): void
    {
        if ($value < 2 || $value > 5) {
            throw new InvalidArgumentException('Некорректная оценка: допустимо от 2 до 5');
        }
        $this->value = $value;
    }

    public function getValue(): int { return $this->value; }
    public function getStudent(): Student { return $this->student; }
    public function getSubject(): string { return $this->subject; }
    public function isAttended(): bool { return $this->attended; }
}

// ================= ИНТЕРФЕЙС ОТЧЁТОВ (слайд 8) =================

interface Reportable
{
    public function generate(): string;
}

// ================= РЕАЛИЗАЦИИ ОТЧЁТОВ (слайд 9) =================

class AverageReport implements Reportable
{
    private array $grades;

    public function __construct(array $grades)
    {
        $this->grades = $grades;
    }

    public function generate(): string
    {
        if (empty($this->grades)) {
            return 'Отчёт по среднему баллу: нет данных';
        }
        $sum = 0;
        foreach ($this->grades as $g) {
            $sum += $g->getValue();
        }
        $avg = round($sum / count($this->grades), 2);
        return 'Отчёт по среднему баллу: ' . $avg;
    }
}

class AttendanceReport implements Reportable
{
    private array $grades;

    public function __construct(array $grades)
    {
        $this->grades = $grades;
    }

    public function generate(): string
    {
        $total = count($this->grades);
        $attended = 0;
        foreach ($this->grades as $g) {
            if ($g->isAttended()) $attended++;
        }
        return 'Отчёт по посещаемости: ' . $attended . ' из ' . $total . ' занятий';
    }
}

class GroupReport implements Reportable
{
    private array $students;

    public function __construct(array $students)
    {
        $this->students = $students;
    }

    public function generate(): string
    {
        $groups = [];
        foreach ($this->students as $s) {
            $groups[$s->getGroup()] = ($groups[$s->getGroup()] ?? 0) + 1;
        }
        $parts = [];
        foreach ($groups as $group => $count) {
            $parts[] = $group . ': ' . $count;
        }
        return 'Отчёт по группам: ' . implode(', ', $parts);
    }
}

// ================= КОМПОЗИЦИЯ (слайд 11) =================

class ReportService
{
    private array $reports;

    public function __construct(array $reports)
    {
        $this->reports = $reports;
    }

    public function getAll(): array
    {
        $result = [];
        foreach ($this->reports as $report) {
            $result[] = $report->generate();
        }
        return $result;
    }
}

// ================= ДАННЫЕ И ЗАПУСК =================

$student1 = new Student('ivanov', 'ИСП-25');
$student2 = new Student('petrova', 'ИСП-25');
$student3 = new Student('sidorov', 'ИСП-24');
$teacher  = new Teacher('smirnov', 'PHP');

$grades = [
    new Grade($student1, 'PHP', 5, true),
    new Grade($student1, 'Математика', 4, true),
    new Grade($student2, 'PHP', 5, false),
    new Grade($student2, 'Базы данных', 3, true),
    new Grade($student3, 'PHP', 4, true),
    new Grade($student3, 'Базы данных', 2, false),
];

$reports = [
    new AverageReport($grades),
    new AttendanceReport($grades),
    new GroupReport([$student1, $student2, $student3]),
];

$service = new ReportService($reports);
$reportLines = $service->getAll();

$users = [$student1, $student2, $student3, $teacher];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ООП в PHP — наследование и полиморфизм</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Электронный журнал</h1>
        <p class="subtitle">Наследование, интерфейсы и полиморфизм</p>

        <h2>
            Пользователи
            <span class="count"><?= count($users) ?></span>
        </h2>
        <ol>
            <?php foreach ($users as $u): ?>
                <li>
                    <span class="text">
                        <?= htmlspecialchars($u->getDisplayName(), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>

        <h2>
            Отчёты (полиморфный вызов)
            <span class="count"><?= count($reportLines) ?></span>
        </h2>
        <ol>
            <?php foreach ($reportLines as $line): ?>
                <li>
                    <span class="text">
                        <?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="summary">
            <span>Все отчёты вызваны через интерфейс <code>Reportable</code></span>
        </div>
    </div>
</body>
</html>