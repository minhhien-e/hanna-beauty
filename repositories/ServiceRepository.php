<?php

require_once __DIR__ . '/../models/Service.php';

class ServiceRepository
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function findAll(): array
    {
        $sql = "SELECT id, category_id, name, price, main_image, images, description, content
                FROM services
                ORDER BY id ASC";
        $stmt = $this->conn->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => $this->mapRowToService($row), $rows);
    }


    public function findByCategoryId(int $categoryId): array
    {
        $sql = "SELECT id, category_id, name, price, main_image, images, description, content
                FROM services
                WHERE category_id = :category_id
                ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['category_id' => $categoryId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => $this->mapRowToService($row), $rows);
    }

    public function findByName(string $name): ?Service
    {
        $sql = "SELECT id, category_id, name, price, main_image, images, description, content
                FROM services
                WHERE name = :name
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['name' => $name]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRowToService($row) : null;
    }

    public function findRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $sql = "SELECT id, category_id, name, price, main_image, images, description, content
                FROM services
                WHERE category_id = :category_id AND id != :exclude_id
                ORDER BY id ASC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => $this->mapRowToService($row), $rows);
    }

    public function create(
        int $categoryId,
        string $name,
        int $price,
        string $mainImage,
        array $images = [],
        string $description = '',
        string $content = ''
    ): ?Service {
        $sql = "INSERT INTO services (category_id, name, price, main_image, images, description, content)
                VALUES (:category_id, :name, :price, :main_image, :images, :description, :content)";
        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'category_id' => $categoryId,
            'name' => $name,
            'price' => $price,
            'main_image' => $mainImage,
            'images' => json_encode($images, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'description' => $description,
            'content' => $content,
        ]);

        $id = $this->conn->lastInsertId();
        if ($id) {
            return new Service((int) $id, $categoryId, $name, $price, $mainImage, $images, $description, $content);
        }
        return null;
    }


    public function delete(int $id): bool
    {
        $sql = "DELETE FROM services WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function mapRowToService(array $row): Service
    {
        $decodedImages = [];
        if (!empty($row['images'])) {
            $parsed = json_decode((string) $row['images'], true);
            if (is_array($parsed)) {
                $decodedImages = $parsed;
            }
        }

        return new Service(
            (int) $row['id'],
            (int) ($row['category_id'] ?? 0),
            (string) ($row['name'] ?? ''),
            (int) ($row['price'] ?? 0),
            (string) ($row['main_image'] ?? ''),
            $decodedImages,
            (string) ($row['description'] ?? ''),
            (string) ($row['content'] ?? '')
        );
    }
}
