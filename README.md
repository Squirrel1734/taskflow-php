# TaskFlow PHP

A small but production-minded task management app built with **PHP 8**, **PDO**, and **SQLite**.

It is designed as a portfolio project to demonstrate clean project structure, CRUD operations, validation, prepared statements, CSRF protection, filtering, and a simple GitHub Actions workflow.
## Preview

![TaskFlow Dashboard](docs/taskflow-dashboard.jpg)
## Features

- Create tasks with title, description, priority, and due date
- Mark tasks as completed / reopen tasks
- Delete tasks
- Search tasks by title or description
- Filter by status and priority
- Dashboard statistics
- Server-side validation
- PDO prepared statements
- CSRF protection
- Responsive interface
- Automatic database creation
- GitHub Actions PHP syntax check

## Tech Stack

- PHP 8.1+
- SQLite
- PDO
- HTML5
- CSS3
- Git / GitHub
- GitHub Actions

## Project Structure

```text
taskflow-php/
├── .github/
│   └── workflows/
│       └── php.yml
├── public/
│   ├── assets/
│   │   └── style.css
│   ├── action.php
│   └── index.php
├── src/
│   ├── Database.php
│   ├── TaskRepository.php
│   ├── Validator.php
│   └── helpers.php
├── storage/
│   └── .gitkeep
├── bootstrap.php
├── .gitignore
├── LICENSE
└── README.md
```

## Requirements

- PHP 8.1 or newer
- PDO SQLite extension enabled

Check your PHP version:

```bash
php -v
```

Check SQLite support:

```bash
php -m | findstr sqlite
```

## Run Locally

Clone the repository:

```bash
git clone https://github.com/Squirrel1734/taskflow-php.git
cd taskflow-php
```

Start PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

Open:

```text
http://localhost:8000
```

The SQLite database will be created automatically inside `storage/`.

## What This Project Demonstrates

This repository intentionally focuses on fundamentals that are useful in junior PHP interviews:

- Separation between data access and presentation
- CRUD with PDO
- Prepared SQL statements
- Basic input validation
- CSRF protection
- HTTP POST actions
- Query-string filtering
- Clean commit history
- Repository documentation
- CI checks with GitHub Actions

## Suggested Improvements

- Authentication and user accounts
- Pagination
- PHPUnit tests
- Docker support
- MySQL support
- REST API endpoints
- Dark mode
- Deployment

## License

MIT License.
