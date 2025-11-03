<?php
session_start();
include 'templates/header.php';

$products_json = file_get_contents('data/products.json');
$products = json_decode($products_json, true);

?>

<h1 class="mb-4">Welcome to our E-Shop</h1>

<div class="row">
    <?php foreach ($products as $product): ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text"><?php echo $product['description']; ?></p>
                    <p class="card-text"><strong>$<?php echo number_format($product['price'], 2); ?></strong></p>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'templates/footer.php'; ?>
