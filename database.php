<?php
class Database {
    private $host = "localhost";
    private $dbname = "data";
    private $username = "root";
    private $password = "";
    protected $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8",
                $this->username,
                $this->password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    // CREATE
    public function create($table, $data) {
        $keys = implode(",", array_keys($data));
        $values = ":" . implode(",:", array_keys($data));
        $sql = "INSERT INTO $table ($keys) VALUES ($values)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // READ
    public function read($table) {
        $stmt = $this->pdo->prepare("SELECT * FROM $table");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($table, $data, $id) {
        $fields = "";
        foreach ($data as $key => $val) {
            $fields .= "$key=:$key,";
        }
        $fields = rtrim($fields, ",");
        $sql = "UPDATE $table SET $fields WHERE id=:id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // DELETE
    public function delete($table, $id) {
        $stmt = $this->pdo->prepare("DELETE FROM $table WHERE id=:id");
        return $stmt->execute(['id' => $id]);
    }
}
