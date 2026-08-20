<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/TaskRepository.php';
require_once __DIR__ . '/src/Validator.php';
require_once __DIR__ . '/src/helpers.php';

$database = new Database(__DIR__ . '/storage/taskflow.sqlite');
$pdo = $database->connect();
$repository = new TaskRepository($pdo);

return $repository;
