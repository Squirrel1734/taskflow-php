<?php

declare(strict_types=1);

/** @var TaskRepository $repository */
$repository = require __DIR__ . '/../bootstrap.php';

$filters = [
    'search' => trim((string)($_GET['search'] ?? '')),
    'status' => (string)($_GET['status'] ?? 'all'),
    'priority' => (string)($_GET['priority'] ?? 'all'),
];

$tasks = $repository->all($filters);
$stats = $repository->stats();
$flash = consume_flash();
$formErrors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['form_errors'], $_SESSION['old']);

function selected(string $current, string $value): string
{
    return $current === $value ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TaskFlow - a clean PHP task management portfolio project">
    <title>TaskFlow PHP</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div>
            <p class="eyebrow">PHP Portfolio Project</p>
            <h1>TaskFlow</h1>
        </div>
        <a class="github-link" href="https://github.com/" target="_blank" rel="noreferrer">GitHub</a>
    </div>
</header>

<main class="container">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <?php if ($formErrors !== []): ?>
        <div class="alert alert-error">
            <strong>Please fix the following:</strong>
            <ul>
                <?php foreach ($formErrors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="stats-grid" aria-label="Task statistics">
        <article class="stat-card">
            <span>Total</span>
            <strong><?= $stats['total'] ?></strong>
        </article>
        <article class="stat-card">
            <span>Open</span>
            <strong><?= $stats['open'] ?></strong>
        </article>
        <article class="stat-card">
            <span>Completed</span>
            <strong><?= $stats['completed'] ?></strong>
        </article>
    </section>

    <section class="layout-grid">
        <aside class="panel">
            <div class="panel-heading">
                <p class="eyebrow">Create</p>
                <h2>New task</h2>
            </div>

            <form action="/action.php" method="post" class="stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="create">

                <label>
                    Title
                    <input
                        type="text"
                        name="title"
                        maxlength="120"
                        required
                        value="<?= e((string)($old['title'] ?? '')) ?>"
                        placeholder="Example: Build portfolio README"
                    >
                </label>

                <label>
                    Description
                    <textarea
                        name="description"
                        maxlength="1000"
                        rows="5"
                        placeholder="Add useful details..."
                    ><?= e((string)($old['description'] ?? '')) ?></textarea>
                </label>

                <div class="two-columns">
                    <label>
                        Priority
                        <select name="priority">
                            <?php $oldPriority = (string)($old['priority'] ?? 'medium'); ?>
                            <option value="low" <?= selected($oldPriority, 'low') ?>>Low</option>
                            <option value="medium" <?= selected($oldPriority, 'medium') ?>>Medium</option>
                            <option value="high" <?= selected($oldPriority, 'high') ?>>High</option>
                        </select>
                    </label>

                    <label>
                        Due date
                        <input
                            type="date"
                            name="due_date"
                            value="<?= e((string)($old['due_date'] ?? '')) ?>"
                        >
                    </label>
                </div>

                <button class="button button-primary" type="submit">Create task</button>
            </form>
        </aside>

        <section class="panel">
            <div class="panel-heading">
                <p class="eyebrow">Workspace</p>
                <h2>Your tasks</h2>
            </div>

            <form class="filters" method="get">
                <input
                    type="search"
                    name="search"
                    value="<?= e($filters['search']) ?>"
                    placeholder="Search tasks..."
                >

                <select name="status">
                    <option value="all" <?= selected($filters['status'], 'all') ?>>All status</option>
                    <option value="open" <?= selected($filters['status'], 'open') ?>>Open</option>
                    <option value="completed" <?= selected($filters['status'], 'completed') ?>>Completed</option>
                </select>

                <select name="priority">
                    <option value="all" <?= selected($filters['priority'], 'all') ?>>All priority</option>
                    <option value="high" <?= selected($filters['priority'], 'high') ?>>High</option>
                    <option value="medium" <?= selected($filters['priority'], 'medium') ?>>Medium</option>
                    <option value="low" <?= selected($filters['priority'], 'low') ?>>Low</option>
                </select>

                <button class="button" type="submit">Filter</button>
                <a class="button button-ghost" href="/">Reset</a>
            </form>

            <div class="task-list">
                <?php if ($tasks === []): ?>
                    <div class="empty-state">
                        <h3>No tasks found</h3>
                        <p>Create your first task or change the current filters.</p>
                    </div>
                <?php endif; ?>

                <?php foreach ($tasks as $task): ?>
                    <article class="task-card <?= (int)$task['is_completed'] === 1 ? 'is-completed' : '' ?>">
                        <div class="task-content">
                            <div class="task-meta">
                                <span class="badge badge-<?= e($task['priority']) ?>">
                                    <?= e(ucfirst($task['priority'])) ?>
                                </span>

                                <?php if ($task['due_date']): ?>
                                    <span>Due <?= e(date('M j, Y', strtotime($task['due_date']))) ?></span>
                                <?php endif; ?>
                            </div>

                            <h3><?= e($task['title']) ?></h3>

                            <?php if ($task['description'] !== ''): ?>
                                <p><?= nl2br(e($task['description'])) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="task-actions">
                            <form action="/action.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                                <button class="button" type="submit">
                                    <?= (int)$task['is_completed'] === 1 ? 'Reopen' : 'Complete' ?>
                                </button>
                            </form>

                            <form action="/action.php" method="post" onsubmit="return confirm('Delete this task?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                                <button class="button button-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </section>
</main>

<footer class="container footer">
    Built with PHP, SQLite, PDO, and GitHub-friendly project practices.
</footer>
</body>
</html>
