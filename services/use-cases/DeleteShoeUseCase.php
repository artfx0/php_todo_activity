<?php
  require_once __DIR__ . "/../dto/DeleteShoeDTO.php";
  require_once __DIR__ . "/../../repository/shoe/ShoeRepository.php";

  $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

  if ($id <= 0) {
    header("Location: ../../views/home.php?error=invalid_id");
    exit;
  }

  $dto  = new DeleteShoeDTO($id);
  $repo = new ShoeRepository();
  $repo->delete($dto->id);

  header("Location: ../../views/home.php?success=true");
  exit;
?>
