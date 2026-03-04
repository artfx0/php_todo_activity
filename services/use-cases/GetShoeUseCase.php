<?php
  include __DIR__ . "/../dto/GetShoeDTO.php";
  include __DIR__ . "/../../repository/shoe/ShoeRepository.php";

  $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

  if ($id <= 0) {
    http_response_code(400);
    header("Location: ../../views/home.php?error=invalid_id");
    exit;
  }

  $dto  = new GetShoeDTO($id);
  $repo = new ShoeRepository();
  $shoe = $repo->getById($dto->id);

  if (!$shoe) {
    http_response_code(404);
    header("Location: ../../views/home.php?error=not_found");
    exit;
  }

  return $shoe;
?>
