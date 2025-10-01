<?php 
class Database
{
    private static $instance;
    private $connection;

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "db_sibaperr";

    
    private function __construct()
    {
        $this->connection = new mysqli($this->host, $this->username, $this->password, $this->database);
        // Check connection
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }

    private function __clone() {} // Prevent cloning of the object
    private function __wakeup() {} // Prevent unserialization of the object
}
