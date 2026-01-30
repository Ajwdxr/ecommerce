<?php

namespace App\Models;

/**
 * User Model
 */
class User
{

    /**
     * Find user by ID
     * @param int $id
     * @return array|null
     */
    public static function find(int $id): ?array
    {
        return fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    /**
     * Find user by email
     * @param string $email
     * @return array|null
     */
    public static function findByEmail(string $email): ?array
    {
        return fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
    }

    /**
     * Get all users with pagination
     * @param int $page
     * @param int $perPage
     * @param string|null $role
     * @return array
     */
    public static function paginate(int $page = 1, int $perPage = 10, ?string $role = null): array
    {
        $offset = ($page - 1) * $perPage;

        $where = "1=1";
        $params = [];

        if ($role !== null) {
            $where .= " AND role = ?";
            $params[] = $role;
        }

        $countSql = "SELECT COUNT(*) as total FROM users WHERE $where";
        $total = fetchOne($countSql, $params)['total'];

        $params[] = $perPage;
        $params[] = $offset;
        $sql = "SELECT id, name, email, phone, role, email_verified, created_at 
                FROM users WHERE $where 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";

        $users = fetchAll($sql, $params);

        return [
            'data' => $users,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage)
        ];
    }

    /**
     * Create new user
     * @param array $data
     * @return int
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO users (name, email, password, phone, role, verification_token) 
                VALUES (?, ?, ?, ?, ?, ?)";

        $verificationToken = bin2hex(random_bytes(32));

        query($sql, [
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['phone'] ?? null,
            $data['role'] ?? 'customer',
            $verificationToken
        ]);

        return (int)lastInsertId();
    }

    /**
     * Update user
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        foreach (['name', 'email', 'phone'] as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (isset($data['password'])) {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";

        query($sql, $params);
        return true;
    }

    /**
     * Verify email
     * @param string $token
     * @return bool
     */
    public static function verifyEmail(string $token): bool
    {
        $sql = "UPDATE users SET email_verified = TRUE, verification_token = NULL 
                WHERE verification_token = ?";
        $stmt = query($sql, [$token]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Create password reset token
     * @param string $email
     * @return string|null
     */
    public static function createResetToken(string $email): ?string
    {
        $user = self::findByEmail($email);
        if (!$user) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $sql = "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE id = ?";
        query($sql, [$token, $expires, $user['id']]);

        return $token;
    }

    /**
     * Reset password with token
     * @param string $token
     * @param string $password
     * @return bool
     */
    public static function resetPassword(string $token, string $password): bool
    {
        $sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL 
                WHERE reset_token = ? AND reset_token_expires > NOW()";
        $stmt = query($sql, [password_hash($password, PASSWORD_DEFAULT), $token]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Get customer count
     * @return int
     */
    public static function customerCount(): int
    {
        return (int)fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'customer'")['count'];
    }

    /**
     * Get recent customers
     * @param int $limit
     * @return array
     */
    public static function recentCustomers(int $limit = 5): array
    {
        return fetchAll(
            "SELECT id, name, email, created_at FROM users WHERE role = 'customer' ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }
}
