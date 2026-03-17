<?php
class DB {
    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO('mysql:host=localhost;port=3306;dbname=dbweb;charset=utf8', 'root', '');
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    public static function select($query, $params = []) {
        $stmt = self::getConnection()->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = self::getConnection()->prepare($query);
        return $stmt->execute($data);
    }

    public static function update($table, $data, $where, $params = []) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = :$key";
        }
        $setStr = implode(', ', $set);
        $query = "UPDATE $table SET $setStr WHERE $where";
        $stmt = self::getConnection()->prepare($query);
        $allParams = array_merge($data, $params);
        return $stmt->execute($allParams);
    }

    public static function delete($table, $where, $params = []) {
        $query = "DELETE FROM $table WHERE $where";
        $stmt = self::getConnection()->prepare($query);
        return $stmt->execute($params);
    }
}
?>