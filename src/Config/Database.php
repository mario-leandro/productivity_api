<?php

namespace App\Config;

use PDO;
use PDOStatement;
use Exception;

class Database
{
    protected ?PDO $db_connection = null;

    function __construct()
    {
        $this->db_connection = $this->getDBConnection();
    }

    public function getDBConnection(): PDO
    {
        $this->db_connection = null;

        try {
            $this->db_connection = new PDO(
                "mysql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
                $_ENV['DB_USER'],
                $_ENV['DB_PASS']
            );

            $this->db_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db_connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $this->db_connection;
        } catch (Exception $e) {
            throw new Exception("Erro ao conectar ao banco de dados: " . $e->getMessage());
        }
    }

    public function sql(string $query): PDOStatement
    {
        return $this->getDBConnection()->prepare($query);
    }

    public function closeConnection(): void
    {
        $this->db_connection = null;
    }

    public function select(string $tabela, array $condicoes = [], int $limit = 5, string $orderBy = "ASC"): array
    {
        // fazer com que o select seja seguro usando ? para evitar SQL injection
        $query = "SELECT * FROM {$tabela}";

        if (!empty($condicoes)) {
            $query .= " WHERE " . implode(" AND ", array_map(fn($k) => "{$k} = ?", array_keys($condicoes)));
        }

        if (!empty($orderBy)) {
            $query .= " ORDER BY id {$orderBy}";
        }

        if ($limit > 0) {
            $query .= " LIMIT {$limit}";
        }

        $stmt = $this->sql($query);
        $stmt->execute(array_values($condicoes));
        return $stmt->fetchAll();
    }

    public function insert(string $tabela, array $dados): int
    {
        $colunas = implode(", ", array_keys($dados));
        $placeholders = implode(", ", array_fill(0, count($dados), "?"));
        $query = "INSERT INTO {$tabela} ({$colunas}) VALUES ({$placeholders})";
        $stmt = $this->sql($query);
        $stmt->execute(array_values($dados));
        return (int)$this->getDBConnection()->lastInsertId();
    }

    public function update(string $tabela, array $dados, array $condicoes): int
    {
        $set = implode(", ", array_map(fn($k) => "{$k} = ?", array_keys($dados)));
        $where = implode(" AND ", array_map(fn($k) => "{$k} = ?", array_keys($condicoes)));
        $query = "UPDATE {$tabela} SET {$set} WHERE {$where}";
        $stmt = $this->sql($query);
        $stmt->execute(array_merge(array_values($dados), array_values($condicoes)));
        return $stmt->rowCount();
    }

    public function delete(string $tabela, array $condicoes): int
    {
        $where = implode(" AND ", array_map(fn($k) => "{$k} = ?", array_keys($condicoes)));
        $query = "DELETE FROM {$tabela} WHERE {$where}";
        $stmt = $this->sql($query);
        $stmt->execute(array_values($condicoes));
        return $stmt->rowCount();
    }
}
