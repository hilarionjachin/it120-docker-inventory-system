<?php
class ProductRepository {
    private PDO $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO products (sku, name, category, quantity, unit_price)
                VALUES (:sku, :name, :category, :quantity, :unit_price)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':sku'        => $data['sku'],
            ':name'       => $data['name'],
            ':category'   => $data['category'],
            ':quantity'   => (int) $data['quantity'],
            ':unit_price' => (float) $data['unit_price'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE products
                SET sku = :sku, name = :name, category = :category,
                    quantity = :quantity, unit_price = :unit_price
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'         => $id,
            ':sku'        => $data['sku'],
            ':name'       => $data['name'],
            ':category'   => $data['category'],
            ':quantity'   => (int) $data['quantity'],
            ':unit_price' => (float) $data['unit_price'],
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
