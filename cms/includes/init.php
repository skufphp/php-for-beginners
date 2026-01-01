<?php

declare(strict_types=1);

/**
 * Registers an autoloader function for automatic class loading.
 * Loads class files from the 'classes' directory based on the class name.
 */

use JetBrains\PhpStorm\NoReturn;

spl_autoload_register(function ($class) {
    require dirname(__DIR__) . "/classes/$class.php";
});

session_start();

require dirname(__DIR__) . '/config.php';

/**
 * Handles errors by throwing an ErrorException with the provided error details.
 *
 * @param int $level The severity level of the error.
 * @param string $message The error message.
 * @param string $file The filename in which the error occurred.
 * @param int $line The line number at which the error occurred.
 * @throws ErrorException
 */
function errorHandler($level, $message, $file, $line)
{
    throw new ErrorException($message, 0, $level, $file, $line);
}

/**
 * @param $exception
 * @return void
 */
#[NoReturn]
function exceptionHandler($exception): void
{
    http_response_code(500);

    echo "<h1>An error occured</h1>\n";
    if (SHOW_ERROR_DETAIL) {
        echo "<p>Uncought exception: '" . get_class($exception) . "'</p>\n";
        echo "<p>Message: '" . $exception->getMessage() . "'</p>\n";
        echo "<p>Stack trace: <pre>" . $exception->getTraceAsString() . "</pre></p>\n";
        echo "<p>In file '" . $exception->getFile() . "' at line " . $exception->getLine() . "</p>\n";
    } else {
        echo "<p>Please try again later.</p>\n";
    }
    exit();
}

set_error_handler('errorHandler');
set_exception_handler('exceptionHandler');