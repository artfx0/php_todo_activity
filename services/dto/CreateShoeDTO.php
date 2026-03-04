<?php
  class CreateShoeDTO {
    public string $brand;
    public string $model;
    public string $size;
    public string $color;
    public int $is_owned;

    public function __construct(string $brand, string $model, string $size, string $color, int $is_owned) {
      $this->brand    = $brand;
      $this->model    = $model;
      $this->size     = $size;
      $this->color    = $color;
      $this->is_owned = $is_owned;
    }
  }
?>
