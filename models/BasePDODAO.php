<?php

namespace models;

use config\Config;
use PDO;
use PDOStatement;

class BasePDODAO
{
    private ?PDO $db = null;

    protected function execRequest(string $sql, array $params = null): PDOStatement|false
    {
        if ($params === null) {
        return $this->getDB()->query($sql);
    }

    $stmt = $this->getDB()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
    }
    private function getDB(): PDO
    {
        if ($this->db === null) {
        $this->db = new PDO(
            Config::get('dsn'),
            Config::get('user'),
            Config::get('pass')
        );
    }
    return $this->db;
    }
}