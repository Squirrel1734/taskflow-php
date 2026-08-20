<?php

declare(strict_types=1);

final class Validator
{
    public static function task(array $input): array
    {
        $errors = [];

        $title = trim((string)($input['title'] ?? ''));
        $description = trim((string)($input['description'] ?? ''));
        $priority = (string)($input['priority'] ?? 'medium');
        $dueDate = trim((string)($input['due_date'] ?? ''));

        $titleLength = function_exists('mb_strlen') ? mb_strlen($title) : strlen($title);
        $descriptionLength = function_exists('mb_strlen') ? mb_strlen($description) : strlen($description);

        if ($title === '') {
            $errors[] = 'Title is required.';
        } elseif ($titleLength > 120) {
            $errors[] = 'Title must be 120 characters or fewer.';
        }

        if ($descriptionLength > 1000) {
            $errors[] = 'Description must be 1000 characters or fewer.';
        }

        if (!in_array($priority, ['low', 'medium', 'high'], true)) {
            $errors[] = 'Priority is invalid.';
        }

        if ($dueDate !== '') {
            $date = DateTime::createFromFormat('Y-m-d', $dueDate);
            if (!$date || $date->format('Y-m-d') !== $dueDate) {
                $errors[] = 'Due date is invalid.';
            }
        }

        return [
            'errors' => $errors,
            'data' => [
                'title' => $title,
                'description' => $description,
                'priority' => $priority,
                'due_date' => $dueDate,
            ],
        ];
    }
}
