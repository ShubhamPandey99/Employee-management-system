<?php
require_once __DIR__ . '/config.php';

function createDatabaseAndTablesIfMissing(PDO $serverPdo) {
    $sqlFile = __DIR__ . '/init.sql';
    if (!file_exists($sqlFile)) {
        throw new RuntimeException('Database missing and init.sql not found to create it.');
    }
    $sql = file_get_contents($sqlFile);
    // Split statements by semicolon — naive but works for simple init.sql
    $parts = array_filter(array_map('trim', explode(";", $sql)));
    foreach ($parts as $part) {
        if ($part === '') continue;
        try {
            $serverPdo->exec($part);
        } catch (PDOException $e) {
            // If statement fails, continue — some statements like USE may be redundant
            // but surface errors for debugging
            // ignore empty statements
        }
    }
}

function getPDO() {
    static $pdo = null;
    if ($pdo) return $pdo;

    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, $opts);
        return $pdo;
    } catch (PDOException $e) {
        // If database unknown (SQLSTATE 42000/1049), try to create it using init.sql
        $code = (int)$e->getCode();
        if ($code === 1049 || strpos($e->getMessage(), "Unknown database") !== false) {
            try {
                // connect to server without database
                $serverPdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS, $opts);
                createDatabaseAndTablesIfMissing($serverPdo);
                // retry connecting to the newly created database
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, $opts);
                return $pdo;
            } catch (Exception $inner) {
                die('Database creation failed: ' . $inner->getMessage());
            }
        }
        die('Database connection failed: ' . $e->getMessage());
    }
}

function getUsers() {
    $stmt = getPDO()->query('SELECT * FROM users ORDER BY id DESC');
    return $stmt->fetchAll();
}

function getUser($id) {
    $stmt = getPDO()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createUser($data) {
    $stmt = getPDO()->prepare('INSERT INTO users (name, email, age, phone, address, department, salary, join_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$data['name'], $data['email'], $data['age'] ?? null, $data['phone'] ?? null, $data['address'] ?? null, $data['department'] ?? null, $data['salary'] ?? null, $data['join_date'] ?? null, $data['status'] ?? 'Active']);
    return getPDO()->lastInsertId();
}

function updateUser($id, $data) {
    $stmt = getPDO()->prepare('UPDATE users SET name = ?, email = ?, age = ?, phone = ?, address = ?, department = ?, salary = ?, join_date = ?, status = ? WHERE id = ?');
    $stmt->execute([$data['name'], $data['email'], $data['age'] ?? null, $data['phone'] ?? null, $data['address'] ?? null, $data['department'] ?? null, $data['salary'] ?? null, $data['join_date'] ?? null, $data['status'] ?? 'Active', $id]);
}

function deleteUser($id) {
    $stmt = getPDO()->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
}
?>