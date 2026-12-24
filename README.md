# Task Manager (To-Do List)

A to-do list web app made with PHP and MySQL for the Back-End course at UFAZ (2026). You can add tasks, give them a category, priority, status and tags, then filter them, archive them and see statistics about your work.

**Live version:** [zaur.alwaysdata.net/todolist](https://zaur.alwaysdata.net/todolist)

## Features

- Add, edit and delete tasks (title, description, category, priority, status, due date, tags, done %)
- Task list with search, filters (status, category, priority, tag, overdue) and sorting
- Dashboard with overdue tasks and the latest tasks
- Archive and restore tasks
- Quick status change from the task list
- Statistics page with charts: tasks by status, category and priority, completion rate and tasks completed per month, with filters by date range
- Messages after each action (task added, task deleted...) and the task list remembers your filters

Some rules the app follows: a completed task is always 100% and gets a completion date, a pending task is 0%, and a new task can't have a due date in the past.

## Built with

- PHP 8 (no framework), PDO
- MySQL / MariaDB
- HTML5, CSS (Flexbox and Grid)
- JavaScript for the progress slider, and [Chart.js](https://www.chartjs.org/) for the charts
- Hosted on [Alwaysdata](https://www.alwaysdata.com/)

## Database

The database has 6 tables:

| Table | Content |
| --- | --- |
| `tasks` | the tasks |
| `categories` | Studies, Work, Shopping, Home |
| `priorities` | Low, Medium, High |
| `statuses` | Pending, In Progress, Completed, Cancelled |
| `tags` | urgent, exam, project, online, errand |
| `task_tags` | links tasks and tags (many-to-many) |

`task_tags` has a primary key on (task_id, tag_id) and uses ON DELETE CASCADE, so the links are removed when a task is deleted. The full script with sample data is in `sql/todolist.sql`.

## Project structure

```
todolist/
├── index.html          form to add a task
├── add_task.php        saves a new task
├── dashboard.php       overview
├── tasks.php           task list with filters
├── edit_task.php       edit a task
├── update_status.php   change the status
├── archive_task.php    archive / restore
├── delete_task.php     delete a task
├── stats.php           statistics and charts
├── classes/            Task, Category, Priority, Status, Tag, Stats
├── includes/           init, header, footer, shared task form
├── css/style.css
├── js/                 form.js, stats.js
└── sql/todolist.sql
```

Each table has its own class in `classes/`, so the pages call methods and the SQL is not mixed with the HTML.

## Security

- All queries use PDO prepared statements, with `bindValue` and `bindParam` and types like `PDO::PARAM_INT`
- The sort column comes from a fixed list, because column names can't be placeholders
- Everything printed on the page goes through `htmlspecialchars`
- Form data is checked in PHP (required fields, ids that exist, valid dates, done % between 0 and 100)
- Delete, archive and status changes are sent with POST, not with links

## Run it yourself

1. Create a MySQL database and import `sql/todolist.sql`.
2. Make a `config` folder next to the project folder (not inside it) and add `connection.inc.php`:

```php
<?php
$host = 'localhost';
$dbname = 'todolist';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
} catch (PDOException $e) {
    exit('Database connection failed: ' . $e->getMessage());
}
```

3. Put the project in your web server folder (for example `htdocs` in XAMPP) and open `index.html` or `dashboard.php`.

The config file is kept outside the project so the database password is never uploaded with the code.
