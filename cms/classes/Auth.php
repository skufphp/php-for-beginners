<?php

declare(strict_types=1);

/**
 * Provides methods for handling user authentication and session validation.
 */
class Auth
{
    /**
     * Checks if the user is currently logged in by verifying the session.
     *
     * @return bool Returns true if the user is logged in, false otherwise.
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'];
    }

    /**
     * Ensures that the user is logged in before proceeding. Terminates the script execution if the user is not logged in.
     *
     * @return void
     */
    public static function requireLogin(): void
    {
        if (!static::isLoggedIn()) {
            die("You must be logged in to create an article.");
        }
    }

    /**
     * Logs the user in by regenerating the session ID and setting the session state.
     *
     * @return void
     */
    public static function login(): void
    {
        session_regenerate_id(true);
        $_SESSION['is_logged_in'] = true;
    }

    /**
     * Logs out the current user by clearing the session data and destroying the session.
     *
     * @return void
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}