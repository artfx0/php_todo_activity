<?php
  interface ShoeRepositoryInterface {
    public function store(string $brand, string $model, string $size, string $color, int $is_owned): void;
    public function getAll(): array;
    public function getById(int $id): ?array;
    public function update(int $id): ?array;
    public function delete(int $id): void;
  }
?>
