<?php
require_once 'class/Product.php';
require_once 'class/Category.php';


$product = new Product();
$category = new Category();

$productId = $_GET['id'];


// Fetch all products with category name
$product = $product->getSingleProductById($productId);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" name="product_name" value="<?= $product['product_name'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" class="form-control" name="price" value="<?= $product['price'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description" value="<?= $product['description'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control">
                <option value="">-- Select Category --</option>

                <?php
                $categories = $category->getAllCategories();

                foreach ($categories as $cat) {
                    // Compare with product's current category_id
                    $selected = ($cat['id'] == $product['category_id']) ? 'selected' : '';
                    echo "<option value='{$cat['id']}' {$selected}>{$cat['category_name']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>

    <?php
    print_r($product)
    ?>
</body>

</html>