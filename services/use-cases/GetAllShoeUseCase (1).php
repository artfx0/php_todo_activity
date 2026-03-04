<?php
  include __DIR__ . "/../../repository/shoe/ShoeRepository.php";

  $repo  = new ShoeRepository();
  $shoes = $repo->getAll();
?>
