<?php
require_once 'class/Category.php';

$category = new Category();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = $_POST['category_name'];

    if (empty($category_name)) {
        echo "<script>alert('Please enter category name'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit();
    }

    $id = $category->createCategory($category_name);

    if ($id) {
        echo "<script>alert('Category created successfully'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    } else {
        echo "<script>alert('Error creating category'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Category</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Navbar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">All Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="create-category.php">Create Category</a>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link" href="#">Pricing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled">Disabled</a>
          </li> -->
        </ul>
      </div>
    </div>
  </nav>
  <div class="container my-4">
    <h1>Create Category</h1>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Category Name</label>
        <input type="text" class="form-control" name="category_name">
      </div>
      <button type="submit" class="btn btn-primary">Create</button>
    </form>

    <h2 class="mt-5">All Categories</h2>
    <table class="table table-dark">
      <thead>
        <tr>
          <th>ID</th>
          <th>Category Name</th>
          <th>Category Details</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $categories = $category->getAllCategories();
        foreach ($categories as $cat) {
          echo "<tr><td>{$cat['id']}</td><td>{$cat['category_name']}</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
