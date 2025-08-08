<?php

class LoginManager {
    private $db;

    public function __construct(DatabaseConnection $db) {
        $this->db = $db;
    }

    public function createSession($username, $password) {
        $query = "SELECT * FROM account_panel WHERE username = ?";
        $result = $this->db->executeQuery($query, [$username]);

        if (!empty($result) && password_verify($password, $result[0]['password'])) {
            // Autentificarea a reușit, se creeaza sesiunea utilizatorului
            session_start();
            $_SESSION['username'] = $username;
            $_SESSION['panelLevel'] = $result[0]['panelLevel'];
            $_SESSION['last_login'] = $result[0]['last_login'];

            // Se actualizeaza data ultimei autentificari în baza de date
            $this->updateLastLogin($username);

            return true;
        } else {
            // Autentificarea a eșuat
            return false;
        }
    }

    public function createAccount($username, $password, $identifier) {
        $hashedPassword = $this->encryptPassword($password);
        $query = "INSERT INTO account_panel (username, password) VALUES (?, ?)";
        $this->db->executeQuery($query, [$username, $hashedPassword]);
        return true;
    }

    public function deleteAccount($accountId) {
        // Verifica daca utilizatorul curent are permisiunea de a șterge contul
        if ($_SESSION['panelLevel'] > $this->getAccountPanelLevel($accountId)) {
            $query = "DELETE FROM account_panel WHERE id = ?";
            $this->db->executeQuery($query, [$accountId]);

            return true;
        } else {
            return false;
        }
    }

    public function associateUsernames() {
        $query = "SELECT account_panel.id, account_panel.username, vrp_users_ids.username AS vrp_username
                  FROM account_panel
                  INNER JOIN vrp_users_ids ON account_panel.id = vrp_users_ids.user_id";
        $result = $this->db->executeQuery($query);

        return $result;
    }

    private function encryptPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    private function updateLastLogin($username) {
        $currentDate = date('d/m/Y');
        $ipAddress = $_SERVER['REMOTE_ADDR'];

        $query = "UPDATE account_panel SET last_login = ? WHERE username = ?";
        $this->db->executeQuery($query, ["$ipAddress/$currentDate", $username]);
    }

    private function getAccountPanelLevel($accountId) {
        $query = "SELECT panelLevel FROM account_panel WHERE id = ?";
        $result = $this->db->executeQuery($query, [$accountId]);

        if (!empty($result)) {
            return $result[0]['panelLevel'];
        } else {
            return 0;
        }
    }
}
