<?php

declare(strict_types=1);

/**
 * Provides methods for user authentication and management.
 */
class User
{
    /**
     * The unique identifier of the user.
     * @var int $id
     */
    public int $id;
    /**
     * The unique username of the user.
     * @var string $username
     */
    public string $username;
    /**
     * The hashed password of the user.
     * @var string $password
     */
    public string $password;

    /**
     * Authenticates a user by verifying the provided username and password.
     *
     * @param PDO $conn The database connection instance.
     * @param string $username The username to be authenticated.
     * @param string $password The password associated with the username.
     * @return bool Returns true if the username and password are correct, otherwise false.
     */
    public static function authenticate(PDO $conn, string $username, string $password): bool
    {
        $sql = "SELECT * 
                FROM user 
                WHERE username = :username";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':username', $username);

        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $stmt->execute();

        $user = $stmt->fetch();
        return $user !== false && password_verify($password, $user->password);
    }
}
