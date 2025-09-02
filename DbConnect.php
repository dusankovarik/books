<?php

class DbConnect {
    private $server = 'localhost';
    private $dbname = 'u538914183_books';
    private $user = 'u538914183_books';
    private $pass = 'ELWF9WckMXqj';
    private $options = array(
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
);

    public function connect() {
        try {
            $conn = new PDO('mysql:host=' . $this->server .
                ';dbname=' . $this->dbname . ';charset=utf8',
            $this->user, $this->pass, $this->options );
            return $conn;
        } catch (PDOException $e) {
            echo "Database Error: " . $e->getMessage();
        }
    }
}
