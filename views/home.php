<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>Shoe Collection</title>
</head>
<body>
  <?php
    include __DIR__ . "/../services/use-cases/GetAllShoeUseCase.php";
  ?>
  <main>
    <div class="container">
      <header>
        <div class="d-flex align-items-center justify-content-between mt-5">
          <h1 class="fs-3 fw-bold">👟 Shoe Collection</h1>
          <a href="create_shoe.php" class="btn btn-primary">Add Shoe <i class="fa-solid fa-plus"></i></a>
        </div>
      </header>

      <?php if (isset($_GET["success"])): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
          Action completed successfully!
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (isset($_GET["error"])): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
          Something went wrong. Please try again.
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <table class="table table-striped table-bordered mt-4">
        <thead>
          <tr>
            <th>Brand</th>
            <th>Model</th>
            <th>Size</th>
            <th>Color</th>
            <th>Status</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($shoes)): ?>
            <tr>
              <td colspan="6" class="text-center">No shoes in your collection yet...</td>
            </tr>
          <?php else: ?>
            <?php foreach ($shoes as $shoe): ?>
              <tr>
                <td class="align-middle"><?= htmlspecialchars($shoe["brand"]) ?></td>
                <td class="align-middle"><?= htmlspecialchars($shoe["model"]) ?></td>
                <td class="align-middle"><?= htmlspecialchars($shoe["size"]) ?></td>
                <td class="align-middle"><?= htmlspecialchars($shoe["color"]) ?></td>
                <td class="align-middle">
                  <?php if ($shoe["is_owned"]): ?>
                    <span class="badge rounded-pill text-bg-success">Owned</span>
                  <?php else: ?>
                    <span class="badge rounded-pill text-bg-warning text-dark">Wishlist</span>
                  <?php endif; ?>
                </td>
                <td class="text-center align-middle">
                  <div class="d-flex align-items-center justify-content-center gap-3">

                    <!-- Toggle owned/wishlist -->
                    <form action="../services/use-cases/UpdateShoeUseCase.php" method="POST">
                      <input type="hidden" name="id" value="<?= $shoe["id"] ?>">
                      <button type="submit"
                        class="btn btn-sm <?= $shoe["is_owned"] ? 'btn-outline-secondary' : 'btn-outline-success' ?>"
                        title="<?= $shoe["is_owned"] ? 'Mark as Wishlist' : 'Mark as Owned' ?>">
                        <i class="fa-solid <?= $shoe["is_owned"] ? 'fa-heart-crack' : 'fa-check' ?>"></i>
                      </button>
                    </form>

                    <!-- Delete -->
                    <form action="../services/use-cases/DeleteShoeUseCase.php" method="POST"
                          onsubmit="return confirm('Are you sure you want to remove this shoe?')">
                      <input type="hidden" name="id" value="<?= $shoe["id"] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>

                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
