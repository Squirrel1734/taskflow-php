<?php

declare(strict_types=1);

/** @var TaskRepository $repository */
$repository = require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

if (!verify_csrf((string)($_POST['csrf_token'] ?? ''))) {
    http_response_code(419);
    exit('Invalid CSRF token');
}

$action = (string)($_POST['action'] ?? '');

try {
    if ($action === 'create') {
        $result = Validator::task($_POST);

        if ($result['errors'] !== []) {
            $_SESSION['form_errors'] = $result['errors'];
            $_SESSION['old'] = $result['data'];
            redirect('/');
        }

        $repository->create($result['data']);
        flash('success', 'Task created successfully.');
    } elseif ($action === 'toggle') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            throw new InvalidArgumentException('Invalid task ID.');
        }

        $repository->toggle((int)$id);
        flash('success', 'Task status updated.');
    } elseif ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            throw new InvalidArgumentException('Invalid task ID.');
        }

        $repository->delete((int)$id);
        flash('success', 'Task deleted.');
    } else {
        throw new InvalidArgumentException('Unknown action.');
    }
} catch (Throwable $exception) {
    flash('error', 'Something went wrong. Please try again.');
}

redirect('/');
