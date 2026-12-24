<?php
declare(strict_types=1);

final class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT userID, username, email, passwordHash
                FROM users
                WHERE email = :email
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':email' => mb_strtolower(trim($email))
        ]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function create(
        string $username,
        string $email,
        string $password
    ): int {
        $sql = 'INSERT INTO users (username, email, passwordHash)
                VALUES (:u, :e, :p)';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':u' => $username,
            ':e' => mb_strtolower(trim($email)),
            ':p' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT userID, username, email
                FROM users
                WHERE userID = :id';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch() ?: null;
    }
}
