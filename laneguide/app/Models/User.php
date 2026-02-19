<?php

class User {

    public static function findByEmail(string $email): ?array {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, password_hash, first_name, last_name, company, phone)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['first_name'] ?? null,
            $data['last_name']  ?? null,
            $data['company']    ?? null,
            $data['phone']      ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public static function setResetToken(int $userId, string $token, string $expiresAt): void {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare(
            'UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?'
        );
        $stmt->execute([$token, $expiresAt, $userId]);
    }

    public static function findByResetToken(string $token): ?array {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM users WHERE reset_token = ? AND reset_token_expires_at > NOW() LIMIT 1'
        );
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function updatePassword(int $userId, string $newPassword): void {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare(
            'UPDATE users SET password_hash = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?'
        );
        $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $userId]);
    }

    public static function updateLastLogin(int $userId): void {
        $pdo  = getDbConnection();
        $stmt = $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
        $stmt->execute([$userId]);
    }
}
