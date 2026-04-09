<?php

session_start();
include 'products.php';

if (isset($_GET['add'])) {
    $_SESSION['cart'][] = $_GET['add'];
    header("Location: cart.php");
    exit();
}

$total = 0;
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container">
        <h1>Your Shopping Cart</h1>
        <table style="width:100%; border-collapse: collapse; background: white;">
            <tr style="background:#eee;">
                <th style="padding:10px; border:1px solid #ddd;">Item</th>

                <th style="padding:10px; border:1px solid #ddd;">Price</th>
            </tr>
            <?php if (!empty($_SESSION['cart'])): ?>
                <?php foreach ($_SESSION['cart'] as $id): ?>
                    <tr>
                        <td style="padding:10px; border:1px solid #ddd;"><?php echo $products[$id]['name']; ?></td>
                        <td style="padding:10px; border:1px solid #ddd;">M<?php echo $products[$id]['price']; ?></td>
                    </tr>
                    <?php $total += $products[$id]['price']; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2" style="padding:10px; text-align:center;">Cart is empty</td></tr>

            <?php endif; ?>
            <tr>
                <td style="padding:10px; font-weight:bold;">Total</td>
                <td style="padding:10px; font-weight:bold;">M<?php echo $total; ?></td>
            </tr>
        </table>
        <br>
        <a href="index.php" class="btn">Continue Shopping</a>
    </div>
</body>
</html>



