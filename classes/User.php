<?php

class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // ✅ REGISTER USER
    public function register($name, $email, $password) {
        // password hash
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table . " (name, email, password) 
                  VALUES (:name, :email, :password)";

        $stmt = $this->conn->prepare($query);

        // bind values
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // ✅ LOGIN USER
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // password verify
            if(password_verify($password, $user['password'])) {
                return $user; // full user data return
            }
        }

        return false;
    }
}