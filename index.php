<?php
require_once 'class/Product.php';
require_once 'class/Category.php';

$product = new Product();
$category = new Category();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];

    if (empty($product_name) || empty($price) || empty($description) || empty($category_id)) {
        echo "<script>alert('Please fill all fields'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit();
    }

    $productId = $product->createProduct($product_name, $price, $description, $category_id);

    if ($productId) {
        echo "<script>alert('Product created successfully'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    } else {
        echo "<script>alert('Error creating product'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Product</title>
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
        <h1>Create Product</h1>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control" name="product_name">
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" class="form-control" name="price">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" class="form-control" name="description">
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Select Category --</option>
                    <?php
                    $categories = $category->getAllCategories();
                    foreach ($categories as $cat) {
                        echo "<option value='{$cat['id']}'>{$cat['category_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
        </form>

        <h2 class="mt-5">All Products</h2>
        <table class="table table-dark my-5">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Description</th>
                    <th scope="col">Category</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $index = 1;
                $products = $product->getAllProducts();
                foreach ($products as $p) {
                ?>
                    <tr>
                        <td><?= $index ?></td>
                        <td><?= $p['product_name'] ?></td>
                        <td><?= $p['price'] ?></td>
                        <td><?= $p['description'] ?></td>
                        <td><?= $p['category_name'] ?></td>
                        <td>
                            <a href="update.php?id=<?= $p['id'] ?>" class="btn btn-info">Edit</a>
                            <span onClick="deleteData(<?= $p['id']; ?>)" class="btn btn-danger">Delete</span>
                        </td>
                    </tr>
                <?php
                    $index++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>