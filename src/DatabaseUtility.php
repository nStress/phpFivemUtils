<?php

class DatabaseUtility {
    private $dbConnection;

    public function __construct(DatabaseConnection $dbConnection) {
        $this->dbConnection = $dbConnection;
    }

    public function createVrpUsersTable() {
        $query = "CREATE TABLE IF NOT EXISTS account_panel (
            id INT PRIMARY KEY,
            username VARCHAR(255),
            password VARCHAR(255),
            last_login VARCHAR(255),
            panelLevel INT
          );";
        $this->dbConnection->executeQuery($query);

        $query = "ALTER TABLE vrp_users
          ADD COLUMN IF NOT EXISTS codGenerat INT,
          ADD COLUMN IF NOT EXISTS token VARCHAR(255);";

        $this->dbConnection->executeQuery($query);
    }
}
