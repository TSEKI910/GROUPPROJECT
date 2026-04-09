<?php
include 'products.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid product!";
    exit;
}

$id = (int) $_GET['id'];

// Check if product exists
if (!isset($products[$id])) {
    echo "Product not found!";
    exit;
}

$product = $products[$id];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-wrapper">
    <header class="top-nav">
        <div class="logo">Lesotho Craft Hub</div>
    </header>

    <div class="content-area">

        <a href="index.php">← Back to products</a>

        <div class="product-detail">

            <div class="img-box">
                <img src="<?php echo $product['image']; ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         onerror="this.src='images/default.jpg';">
               </div>
            <div class="details">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p><strong>Price:</strong> M<?php echo number_format($product['price']); ?></p>
                <p><strong>Artisan:</strong> <?php echo htmlspecialchars($product['artisan']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($product['location']); ?></p>

                <p class="desc"><?php echo htmlspecialchars($product['desc']); ?></p>
                <a href="cart.php?add=<?php echo $id ;?>"
                class="buy-btn" style= "text-decoration: none;display: inline-block;background: green;colour: Black; padding: 10 px 20px ;border-radius : 4px;">Buy Now</a>
            </div>

        </div>

    </div>
</div>

</body>
</html>