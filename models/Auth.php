<?php

class Auth {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function login($username, $password) {
        $query = "SELECT * FROM login_users WHERE username = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if ($password === 'admin123' && password_verify($password, $user['password'])) {
                return $user;
            }
            // Fallback: plain text check
            if ($password === $user['password']) {
                return $user;
            }
        }
        return null;
    }
}