<?php

class DatabaseConnection {
    private $servername;
    private $username;
    private $password;
    private $dbname;
    private $conn;

    public function __construct($servername, $username, $password, $dbname = null) {
        $this->servername = $servername;
        $this->username = $username;
        $this->password = $password;
        $this->dbname = $dbname;
    }

    private function connect($dbname = null) {
        if ($this->conn && $this->conn->ping()) {
            return;
        }

        if ($dbname === null) {
            $dbname = $this->dbname;
        }

        $this->conn = new mysqli($this->servername, $this->username, $this->password, $dbname);

        if ($this->conn->connect_error) {
            die("Conexiunea la baza de date a esuat: " . $this->conn->connect_error);
        }
    }

    public function executeQuery($query, $params = [], $dbname = null) {
        $this->connect($dbname);

        $stmt = $this->conn->prepare($query);

        if ($stmt === false) {
            die("Query preparation failed: " . $this->conn->error);
        }

        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result === false) {
            return [];
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();

        return $data;
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
