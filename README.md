# Долг за 15.09.26

Практическая работа по PHP: «Наследование, полиморфизм и интерфейсы».

Мини-приложение на PHP: электронный журнал с иерархией пользователей (User → Student, Teacher), интерфейсом Reportable и отчётами (AverageReport, AttendanceReport, GroupReport).

## Функционал

- Наследование классов User → Student, Teacher
- Переопределение методов (getRoleName)
- Интерфейс Reportable с методом generate()
- Полиморфный вызов отчётов через общий интерфейс
- Композиция: ReportService использует отчёты

## Файлы

- `index.php` — классы, интерфейсы, отчёты и вывод
- `style.css` — дизайн (розовый + голубой)

## Запуск

Проект на GitHub: [Flover-q/17.09.26](https://github.com/Flover-q/17.09.26)

Для локального запуска откройте файл `index.php` через встроенный сервер:
```bash
C:\php\php.exe -S localhost:8000
