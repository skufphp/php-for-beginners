<?php

declare(strict_types=1);

use JetBrains\PhpStorm\NoReturn;

/**
 * Represents a utility class for URL-related operations, such as redirection.
 */
class Url
{
    /**
     * Redirects the user to the specified path using either HTTP or HTTPS protocol, based on the server configuration.
     *
     * @param string $path The relative path to which the user should be redirected.
     * @return void
     */
    #[NoReturn]
    public static function redirect(string $path): void
    {
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            $protocol = 'https';
        } else {
            $protocol = 'http';
        }

        header("Location: $protocol://" . $_SERVER['HTTP_HOST'] . $path);

        exit;
    }
}