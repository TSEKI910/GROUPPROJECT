<?php include 'products.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Lesotho Craft Hub</title>
</head>
<body>
    <div class="main-wrapper">
        <header class="top-nav">
            <div class="logo">Lesotho Craft Hub</div>
        </header>

        <div class="content-area">
            
            <section class="hero-banner">
                <h1 >Handmade Crafts</h1>
                <p style="font-style:italic;">Authentic treasures from local artisans. (<?php echo count($products); ?> items available)</p>
            </section>

            <?php foreach ($products as $id => $item): ?>
            <div class="product-card">
                <div class="img-box">
                    <img src="<?php echo $item['image']; ?>" 
                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                         onerror="this.src='images/default.jpg';">
                </div>
                
                <div class="details">
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p><strong>Artisan:</strong> <?php echo htmlspecialchars($item['artisan']); ?></p>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                </div>

                <div class="pricing-zone">
                    <div class="price-info">
                        <span class="price-val">M<?php echo number_format($item['price']); ?></span>
                        <p class="sub-label">Current Rate</p>
                    </div>
                    <a href="product.php?id=<?php echo $id; ?>" class="view-btn">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>