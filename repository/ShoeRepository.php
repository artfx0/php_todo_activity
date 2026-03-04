<?php
  require_once __DIR__ . "/ShoeRepositoryInterface.php";
  require_once __DIR__ . "/../../config/database.php";

  class ShoeRepository implements ShoeRepositoryInterface {
    private mysqli $conn;

    public function __construct() {
      global $conn;
      $this->conn = $conn;
    }

    public function store(string $brand, string $model, string $size, string $color, int $is_owned): void {
      $stmt = $this->conn->prepare(
        "INSERT INTO shoes (brand, model, size, color, is_owned) VALUES (?, ?, ?, ?, ?)"
      );
      $stmt->bind_param("ssssi", $brand, $model, $size, $color, $is_owned);
      $stmt->execute();
      $stmt->close();
    }

    public function getAll(): array {
      $res = $this->conn->query("SELECT * FROM shoes ORDER BY id DESC");
      return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array {
      $stmt = $this->conn->prepare("SELECT * FROM shoes WHERE id = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $result = $stmt->get_result()->fetch_assoc();
      $stmt->close();
      return $result ?? null;
    }

    public function update(int $id): ?array {
      // Get current ownership status
      $stmt = $this->conn->prepare("SELECT is_owned FROM shoes WHERE id = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $result = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      if (!$result) {
        return null;
      }

      // Toggle: Owned (1) <-> Wishlist (0)
      $newStatus = ((int)$result["is_owned"]) === 1 ? 0 : 1;

      $stmt = $this->conn->prepare("UPDATE shoes SET is_owned = ? WHERE id = ?");
      $stmt->bind_param("ii", $newStatus, $id);
      $stmt->execute();
      $stmt->close();

      return $this->getById($id);
    }

    public function delete(int $id): void {
      $stmt = $this->conn->prepare("DELETE FROM shoes WHERE id = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $stmt->close();
    }
  }
?>
