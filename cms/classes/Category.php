<?php

declare(strict_types=1);

class Category
{
    /**
     * Retrieves all entries from the category table in the database.
     *
     * @param PDO $conn The database connection object.
     * @return array An array of all retrieved rows from the category table, each as an associative array.
     */
    public static function getAll(PDO $conn): array
    {
        $sql = "SELECT * 
                FROM category
                ORDER BY name";

        $results = $conn->query($sql);

        return $results->fetchAll(PDO::FETCH_ASSOC);
    }
}