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
  <title>Add Shoe</title>
</head>
<body>
  <main>
    <div class="container min-vh-100 d-flex flex-column align-items-center justify-content-center">
      <h1 class="text-center mb-4">👟 Add Shoe</h1>

      <?php if (isset($_GET["error"]) && $_GET["error"] === "empty_fields"): ?>
        <div class="alert alert-danger w-50" role="alert">
          Brand and model cannot be empty. Please fill in all required fields.
        </div>
      <?php endif; ?>

      <form action="../services/use-cases/CreateShoeUseCase.php" method="POST" class="w-50">
        <div class="mb-3">
          <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
          <input type="text" name="brand" id="brand" class="form-control" placeholder="e.g. Nike, Adidas..." required>
        </div>
        <div class="mb-3">
          <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
          <input type="text" name="model" id="model" class="form-control" placeholder="e.g. Air Max 90..." required>
        </div>
        <div class="mb-3">
          <label for="size" class="form-label">Size</label>
          <input type="text" name="size" id="size" class="form-control" placeholder="e.g. US 10, EU 44...">
        </div>
        <div class="mb-3">
          <label for="color" class="form-label">Color</label>
          <input type="text" name="color" id="color" class="form-control" placeholder="e.g. Black/White...">
        </div>
        <div class="mb-3">
          <label for="is_owned" class="form-label">Status</label>
          <select name="is_owned" id="is_owned" class="form-select">
            <option value="1">Owned</option>
            <option value="0">Wishlist</option>
          </select>
        </div>
        <div class="d-flex align-items-center justify-content-end gap-3">
          <a class="btn btn-outline-secondary" href="home.php">
            <i class="fa-solid fa-arrow-left"></i> Back
          </a>
          <button type="submit" class="btn btn-primary">
            Add <i class="fa-solid fa-plus"></i>
          </button>
        </div>
      </form>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
