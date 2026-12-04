<?php

require_once __DIR__ . '/../models/Category.php';

class CategoryRepository
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function findAll(): array
    {
        $sql = "SELECT id, name, image, description FROM categories ORDER BY id ASC";
        $stmt = $this->conn->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => $this->mapRowToCategory($row), $rows);
    }

    public function findById(int $id): ?Category
    {
        $sql = "SELECT id, name, image, description FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRowToCategory($row) : null;
    }

    public function create(string $name, ?string $imagePath, ?string $description): ?Category
    {
        $sql = "INSERT INTO categories (name, image, description) VALUES (:name, :image, :description)";
        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'name' => $name,
            'image' => $imagePath ?? '',
            'description' => $description ?? '',
        ]);

        $id = $this->conn->lastInsertId();
        if ($id) {
            return new Category((int) $id, $name, $imagePath ?? '', $description ?? '');
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function mapRowToCategory(array $row): Category
    {
        return new Category(
            (int) $row['id'],
            (string) ($row['name'] ?? ''),
            (string) ($row['image'] ?? ''),
            (string) ($row['description'] ?? '')
        );
    }
}