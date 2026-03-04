<?php
  require_once __DIR__ . "/../dto/CreateShoeDTO.php";
  require_once __DIR__ . "/../../repository/shoe/ShoeRepository.php";

  $brand    = trim($_POST["brand"] ?? "");
  $model    = trim($_POST["model"] ?? "");
  $size     = trim($_POST["size"] ?? "");
  $color    = trim($_POST["color"] ?? "");
  $is_owned = isset($_POST["is_owned"]) ? (int)$_POST["is_owned"] : 1;

  if (empty($brand) || empty($model)) {
    header("Location: ../../views/create_shoe.php?error=empty_fields");
    exit;
  }

  $dto  = new CreateShoeDTO($brand, $model, $size, $color, $is_owned);
  $repo = new ShoeRepository();
  $repo->store($dto->brand, $dto->model, $dto->size, $dto->color, $dto->is_owned);

  header("Location: ../../views/home.php?success=true");
  exit;
?>
