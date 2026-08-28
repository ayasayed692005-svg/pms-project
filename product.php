<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$products = [];

if (file_exists(__DIR__ . '/db.php')) {
    require_once __DIR__ . '/db.php';
}

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $products = [];
    }
}

if (empty($products)) {
    $products = [
        [
            'id' => 1,
            'name' => 'Matte Velvet Lipstick',
            'price' => 15.99,
            'description' => 'Long-lasting matte velvet lipstick with high pigmentation and lightweight feel.',
            'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=500&q=80'
        ],
        [
            'id' => 2,
            'name' => 'Liquid Glow Foundation',
            'price' => 24.50,
            'description' => 'Full coverage liquid foundation for natural, radiant glowing skin.',
            'image' => 'https://images.unsplash.com/photo-1631729371254-42c2892f0e6e?w=500&q=80'
        ],
        [
            'id' => 3,
            'name' => 'Nude Eyeshadow Palette',
            'price' => 29.99,
            'description' => 'Versatile 12-shade eyeshadow palette featuring shimmer and matte tones.',
            'image' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=500&q=80'
        ],
        [
            'id' => 4,
            'name' => 'Volumizing Mascara',
            'price' => 12.00,
            'description' => 'Waterproof mascara providing dramatic volume and curl for all-day wear.',
            'image' => 'https://images.unsplash.com/photo-1560700322-031267868019?w=500&q=80'
        ],
        [
            'id' => 5,
            'name' => 'Soft Pink Blush',
            'price' => 18.50,
            'description' => 'Silky powder blush giving a healthy, vibrant flush to your cheeks.',
            'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=500&q=80'
        ],
        [
            'id' => 6,
            'name' => 'Setting Powder & Spray Set',
            'price' => 22.00,
            'description' => 'Controls shine and sets makeup for a flawless finish all day long.',
            'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=500&q=80'
        ]
    ];
}
?>

<div class="product-catalog-container" style="padding: 20px;">
    <h2 style="text-align: center; margin-bottom: 25px;">Product Catalog</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        <?php foreach ($products as $product): ?>
            <?php 
                $id = isset($product['id']) ? $product['id'] : 0;
                $name = isset($product['name']) ? $product['name'] : (isset($product['title']) ? $product['title'] : 'Product');
                $price = isset($product['price']) ? floatval($product['price']) : 0.00;
                $description = isset($product['description']) ? $product['description'] : '';
                
                $imgRaw = isset($product['image']) ? $product['image'] : (isset($product['img']) ? $product['img'] : '');
                
                if (filter_var($imgRaw, FILTER_VALIDATE_URL)) {
                    $imagePath = $imgRaw;
                } elseif (!empty($imgRaw)) {
                    $imagePath = '../uploads/' . htmlspecialchars($imgRaw);
                } else {
                    $imagePath = 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=500&q=80';
                }
            ?>
            <div class="product-card" style="border: 1px solid #e0e0e0; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between;">
                
                <div>
                    <div style="width: 100%; height: 220px; overflow: hidden; background-color: #f9f9f9;">
                        <img src="<?php echo $imagePath; ?>" 
                             alt="<?php echo htmlspecialchars($name); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=500&q=80';">
                    </div>

                    <div style="padding: 15px;">
                        <h3 style="margin: 0 0 10px 0; font-size: 1.2rem; color: #333;">
                            <?php echo htmlspecialchars($name); ?>
                        </h3>
                        <p style="color: #666; font-size: 0.9rem; line-height: 1.4; margin-bottom: 12px;">
                            <?php echo htmlspecialchars(mb_strimwidth($description, 0, 80, '...')); ?>
                        </p>
                    </div>
                </div>

                <div style="padding: 15px; border-top: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 1.25rem; font-weight: bold; color: #d63384;">
                        $<?php echo number_format($price, 2); ?>
                    </span>
                    
                    <a href="product-details.php?id=<?php echo $id; ?>" 
                       style="background-color: #333; color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 5px; font-size: 0.85rem;">
                        View Details
                    </a>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</div>