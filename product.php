<?php
session_start();
include 'templates/header.php';

$products_json = file_get_contents('data/products.json');
$products = json_decode($products_json, true);

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

foreach ($products as $p) {
    if ($p['id'] === $product_id) {
        $product = $p;
        break;
    }
}

if ($product): ?>

<div class="row">
    <div class="col-md-6">
        <img src="<?php echo $product['image']; ?>" class="img-fluid" alt="<?php echo $product['name']; ?>">
    </div>
    <div class="col-md-6">
        <h1><?php echo $product['name']; ?></h1>
        <p><?php echo $product['description']; ?></p>
        <p class="h3"><strong>$<?php echo number_format($product['price'], 2); ?></strong></p>
        
        <form action="cart.php" method="post" class="mt-4">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="row">
                <div class="col-md-4">
                    <input type="number" name="quantity" value="1" min="1" class="form-control">
                </div>
                <div class="col-md-8">
                    <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php else: ?>
    <div class="alert alert-danger">Product not found!</div>
<?php endif;

include 'templates/footer.php';
?>
