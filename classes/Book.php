<?php

class Book
{
    private $conn;
    private $table = "books";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // ADD BOOK
    public function add($user_id, $name, $author, $genre, $publish_date)
    {
        $query = "INSERT INTO $this->table (user_id, name, author, genre, publish_date)
                  VALUES (:user_id, :name, :author, :genre, :publish_date)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':genre', $genre);
        $stmt->bindParam(':publish_date', $publish_date);

        return $stmt->execute();
    }

    // GET USER BOOKS
    public function getByUser($user_id)
    {
        $query = "SELECT * FROM $this->table WHERE user_id = :user_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt;
    }

    // GET SINGLE BOOK
    public function getSingle($id)
    {
        $query = "SELECT * FROM $this->table WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($id, $name, $author, $genre, $publish_date)
    {
        $query = "UPDATE $this->table 
                  SET name=:name, author=:author, genre=:genre, publish_date=:publish_date
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':genre', $genre);
        $stmt->bindParam(':publish_date', $publish_date);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    // DELETE
    public function delete($id)
    {
        $query = "DELETE FROM $this->table WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
