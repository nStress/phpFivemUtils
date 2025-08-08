<?php

class RegistrationManager {
    private $db;

    public function __construct(DatabaseConnection $db) {
        $this->db = $db;
    }

    public function registerUser($loginName, $password, $generatedCode) {
        // Verifica daca exista codGenerat în tabela vrp_users
        $query = "SELECT * FROM vrp_users WHERE codGenerat = ?";
        $result = $this->db->executeQuery($query, [$generatedCode]);

        if (!empty($result)) {
            $id = $result[0]['id'];
            $username = $result[0]['username'];
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Genereaza un token unic pentru cont
            $token = $this->generateToken();

            // Insereaza datele în tabela account_panel
            $query = "INSERT INTO account_panel (id, username, password, token) VALUES (?, ?, ?, ?)";
            $this->db->executeQuery($query, [$id, $username, $hashedPassword, $token]);

            // Actualizeaza coloana codGenerat în tabela vrp_users
            $query = "UPDATE vrp_users SET codGenerat = 0 WHERE id = ?";
            $this->db->executeQuery($query, [$id]);

            return true;
        } else {
            // Codul generat nu exista în tabela vrp_users
            return false;
        }
    }

    private function generateToken() {
        return bin2hex(random_bytes(16));
    }
}
