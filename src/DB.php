<?php

namespace App;

use PDO;
use PDOException;
use InvalidArgumentException;

class DB {
    private $conn;

    public function __construct(){
        $servername = getenv('DB_HOST') ?: "127.0.0.1";
        $username = getenv('DB_USER') ?: "root";
        $password = getenv('DB_PASSWORD') ?: "example";
        $port = getenv('DB_PORT') ?: 33061;
        $dbname = getenv('DB_NAME') ?: "project";

        try {
            $this->conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            throw new PDOException("Connection failed: " . $e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    public function all(string $table, string $class){
        $sql = "SELECT * FROM " . $this->identifier($table);
        $result = $this->conn->query($sql);
        $result->setFetchMode(PDO::FETCH_CLASS, $class);
        return $result->fetchAll();
    }

    public function find(string $table, string $class, $id){
        $sql = "SELECT * FROM " . $this->identifier($table) . " WHERE `id` = :id";
        $result = $this->conn->prepare($sql);
        $result->bindValue(':id', $id, PDO::PARAM_INT);
        $result->execute();
        $result->setFetchMode(PDO::FETCH_CLASS, $class);
        return $result->fetch();
    }

    public function where(string $table, string $class, $field, $value){
        $sql = "SELECT * FROM " . $this->identifier($table)
            . " WHERE " . $this->identifier($field) . " = :value";
        $result = $this->conn->prepare($sql);
        $result->bindValue(':value', $value);
        $result->execute();
        $result->setFetchMode(PDO::FETCH_CLASS, $class);
        return $result->fetchAll();
    }

    public function insert($table, $fields) {
        if (!is_array($fields) || count($fields) === 0) {
            throw new InvalidArgumentException('Insert fields cannot be empty');
        }

        $fieldNames = array_keys($fields);
        $placeholders = [];
        foreach ($fieldNames as $index => $name) {
            $placeholders[] = ':field' . $index;
        }

        $quotedNames = array_map([$this, 'identifier'], $fieldNames);
        $sql = "INSERT INTO " . $this->identifier($table)
            . " (" . implode(', ', $quotedNames) . ") VALUES ("
            . implode(', ', $placeholders) . ")";

        $result = $this->conn->prepare($sql);
        foreach ($fieldNames as $index => $name) {
            $result->bindValue(':field' . $index, $fields[$name]);
        }
        $result->execute();
        return $this->conn->lastInsertId();
    }

    public function update($table, $fields, $id) {
        if (!is_array($fields) || count($fields) === 0) {
            throw new InvalidArgumentException('Update fields cannot be empty');
        }

        $assignments = [];
        foreach (array_keys($fields) as $index => $name) {
            $assignments[] = $this->identifier($name) . ' = :field' . $index;
        }

        $sql = "UPDATE " . $this->identifier($table)
            . " SET " . implode(', ', $assignments) . " WHERE `id` = :id";
        $result = $this->conn->prepare($sql);
        foreach (array_keys($fields) as $index => $name) {
            $result->bindValue(':field' . $index, $fields[$name]);
        }
        $result->bindValue(':id', $id, PDO::PARAM_INT);
        $result->execute();
        return $result->rowCount();
    }

    public function delete($table, $id) {
        $sql = "DELETE FROM " . $this->identifier($table) . " WHERE `id` = :id";
        $result = $this->conn->prepare($sql);
        $result->bindValue(':id', $id, PDO::PARAM_INT);
        $result->execute();
        return $result->rowCount();
    }

    private function identifier($name) {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException('Invalid SQL identifier');
        }
        return '`' . $name . '`';
    }
}