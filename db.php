<?php
// "Database" using JSON file just for demo.
// In real projects you would use MySQL/PostgreSQL with PDO.

const DB_FILE = __DIR__ . '/users.json';

function db_get_users(): array {
    if (!file_exists(DB_FILE)) {
        file_put_contents(DB_FILE, json_encode([]));
    }

    $json = file_get_contents(DB_FILE);
    $data = json_decode($json, true);
    return $data ?: [];
}

function db_find_user(int $id): ?array {
    $users = db_get_users();
    foreach ($users as $user) {
        if ($user['id'] === $id) {
            return $user;
        }
    }
    return null;
}

function db_add_user(string $name, string $email): array {
    $users = db_get_users();

    $id = 1;
    if (!empty($users)) {
        $last = end($users);
        $id = $last['id'] + 1;
    }

    $user = [
        'id' => $id,
        'name' => $name,
        'email' => $email,
    ];

    $users[] = $user;
    file_put_contents(DB_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return $user;
}
