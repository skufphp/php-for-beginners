<?php

declare(strict_types=1);

/**
 * Class responsible for managing the connection to the database.
 */
class Database
{
    /**
     * /**
     * Database host address.
     *
     * @var string
     */
    protected string $db_host;

    /**
     * Database name.
     *
     * @var string
     */
    protected string $db_name;

    /**
     * Database username for authentication.
     *
     * @var string
     */
    protected string $db_user;

    /**
     * Database password for authentication.
     *
     * @var string
     */
    protected string $db_pass;

    /**
     * Constructor method to initialize database connection settings.
     *
     * @param string $host The database host.
     * @param string $name The name of the database.
     * @param string $user The username for database access.
     * @param string $password The password for database access.
     *
     * @return void
     */
    public function __construct(string $host, string $name, string $user, string $password)
    {
        $this->db_host = $host;
        $this->db_name = $name;
        $this->db_user = $user;
        $this->db_pass = $password;
    }

    /**
     * Establishes and returns a PDO connection to the database.
     *
     * @return PDO PDO instance connected to the specified database.
     */
    public function getConn(): PDO
    {
        $dsn = "mysql:host=$this->db_host;dbname=$this->db_name;charset=utf8mb4";

        try {
            $db = new PDO($dsn, $this->db_user, $this->db_pass);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $db;

        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            exit;
        }
    }
}
