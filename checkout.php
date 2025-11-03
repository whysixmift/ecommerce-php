<?php
session_start();
include 'templates/header.php';

$cart_empty = empty($_SESSION['cart']);
$order_placed = false;

if (isset($_POST['place_order']) && !$cart_empty) {
    // Here you would normally process the payment and save the order
    
    // For this prototype, we'll just clear the cart and show a success message
    $_SESSION['cart'] = [];
    $order_placed = true;
}

?>

<h1 class="mb-4">Checkout</h1>

<?php if ($order_placed): ?>
    <div class="alert alert-success">
        <strong>Thank you for your order!</strong> Your order has been placed successfully.
    </div>
<?php elseif ($cart_empty): ?>
    <div class="alert alert-warning">
        Your cart is empty. Please add some products before checking out.
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Shipping Information</div>
                <div class="card-body">
                    <form action="checkout.php" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Shipping Address</label>
                            <textarea id="address" name="address" class="form-control" required></textarea>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Credit Card Number</label>
                            <input type="text" id="card_number" name="card_number" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expiry_date" class="form-label">Expiry Date</label>
                                <input type="text" id="expiry_date" name="expiry_date" class="form-control" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" id="cvv" name="cvv" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" name="place_order" class="btn btn-primary w-100">Place Order</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Order Summary</div>
                <div class="card-body">
                    <!-- Order summary will be displayed here -->
                    <p>Your order summary will be shown here.</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'templates/footer.php'; ?>
