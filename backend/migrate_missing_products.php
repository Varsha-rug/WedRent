<?php
include "config.php";

$products = [
    // JEWELLERY - BRIDAL
    ['name' => 'Royal Kundan Bridal Set', 'category' => 'jewellery_bridal', 'price' => 4500, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/bridal1.jpg', 'description' => 'Exquisite kundan bridal set for a royal wedding look.'],
    ['name' => 'Polki Diamond Wedding Choker', 'category' => 'jewellery_bridal', 'price' => 6800, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/bridal2.jpg', 'description' => 'Stunning Polki diamond choker perfect for grand weddings.'],
    ['name' => 'Traditional Gold-Plated Set', 'category' => 'jewellery_bridal', 'price' => 3200, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/bridal3.jpg', 'description' => 'Classic gold-plated jewellery set with traditional motifs.'],
    ['name' => 'Emerald Studded Bridal Haar', 'category' => 'jewellery_bridal', 'price' => 5500, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/bridal4.jpg', 'description' => 'Elegant long bridal haar studded with precious emeralds.'],
    ['name' => 'Pearl Bridal Statement Set', 'category' => 'jewellery_bridal', 'price' => 6299, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/b5.jpg', 'description' => 'Lustrous pearl statement set for the modern bride.'],
    ['name' => 'Emerald Bridal Luxury Set', 'category' => 'jewellery_bridal', 'price' => 9199, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/b6.jpg', 'description' => 'Luxurious emerald-themed bridal set for a standout appearance.'],
    ['name' => 'Heavy Gold Plated Bridal Set', 'category' => 'jewellery_bridal', 'price' => 7899, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/b7.jpg', 'description' => 'Crafted heavy gold plated bridal set with intricate details.'],
    ['name' => 'Ruby Stone Bridal Set', 'category' => 'jewellery_bridal', 'price' => 8999, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/b8.jpg', 'description' => 'Vibrant ruby stone studded set for a traditional touch.'],
    ['name' => 'South Indian Temple Bridal Set', 'category' => 'jewellery_bridal', 'price' => 6799, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/b9.jpg', 'description' => 'Authentic South Indian temple jewellery set with divine motifs.'],
    ['name' => 'Luxury Diamond Layered Set', 'category' => 'jewellery_bridal', 'price' => 9499, 'rental_days' => 3, 'main_image' => 'images/jewellery/bridal/b10.jpg', 'description' => 'Multi-layered diamond finish set for maximum sparkle.'],

    // JEWELLERY - KUNDAN
    ['name' => 'Royal Heavy Kundan Set', 'category' => 'jewellery_kundan', 'price' => 6499, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k1.jpg', 'description' => 'Heavy kundan set for a majestic royal look.'],
    ['name' => 'Layered Kundan Bridal Set', 'category' => 'jewellery_kundan', 'price' => 7299, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k2.jpg', 'description' => 'Beautifully layered kundan pieces.'],
    ['name' => 'Pearl Drop Kundan Set', 'category' => 'jewellery_kundan', 'price' => 5999, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k3.jpg', 'description' => 'Elegant kundan with delicate pearl drops.'],
    ['name' => 'Traditional Rajwadi Kundan', 'category' => 'jewellery_kundan', 'price' => 8199, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k4.jpg', 'description' => 'Traditional Rajwadi style kundan jewellery.'],
    ['name' => 'Antique Kundan Choker', 'category' => 'jewellery_kundan', 'price' => 4999, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k5.jpg', 'description' => 'Classic antique finish kundan choker.'],
    ['name' => 'Green Stone Kundan Set', 'category' => 'jewellery_kundan', 'price' => 6799, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k6.jpg', 'description' => 'Kundan set accented with green stones.'],
    ['name' => 'Ruby Kundan Bridal Set', 'category' => 'jewellery_kundan', 'price' => 7999, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k7.jpg', 'description' => 'Magnificent ruby kundan bridal set.'],
    ['name' => 'Heavy Statement Kundan Set', 'category' => 'jewellery_kundan', 'price' => 9499, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k8.jpg', 'description' => 'Large statement kundan piece.'],
    ['name' => 'Classic Pearl Kundan', 'category' => 'jewellery_kundan', 'price' => 5799, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k9.jpg', 'description' => 'Timeless combination of kundan and pearls.'],
    ['name' => 'Luxury Double Layer Kundan', 'category' => 'jewellery_kundan', 'price' => 8899, 'rental_days' => 3, 'main_image' => 'images/jewellery/kundan/k10.jpg', 'description' => 'Double layered kundan for grand occasions.'],

    // JEWELLERY - TEMPLE
    ['name' => 'Classic South Indian Temple Set', 'category' => 'jewellery_temple', 'price' => 6499, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t1.jpg', 'description' => 'Traditional South Indian temple jewellery.'],
    ['name' => 'Lakshmi Motif Temple Necklace', 'category' => 'jewellery_temple', 'price' => 7299, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t2.jpg', 'description' => 'Divine Lakshmi motif temple necklace.'],
    ['name' => 'Temple Jewellery with Ruby Stones', 'category' => 'jewellery_temple', 'price' => 8199, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t3.jpg', 'description' => 'Ruby stone studded temple set.'],
    ['name' => 'Heavy Goddess Design Temple Set', 'category' => 'jewellery_temple', 'price' => 9499, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t4.jpg', 'description' => 'Large goddess design for temple jewellery.'],
    ['name' => 'Temple Choker with Coins', 'category' => 'jewellery_temple', 'price' => 5799, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t5.jpg', 'description' => 'Unique temple choker with gold coin patterns.'],
    ['name' => 'Emerald Temple Bridal Set', 'category' => 'jewellery_temple', 'price' => 8899, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t6.jpg', 'description' => 'Emerald accented temple bridal set.'],
    ['name' => 'Traditional Temple Haram Set', 'category' => 'jewellery_temple', 'price' => 7499, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t7.jpg', 'description' => 'Traditional long temple haram.'],
    ['name' => 'South Indian Antique Temple Set', 'category' => 'jewellery_temple', 'price' => 6999, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t8.jpg', 'description' => 'Antique finish South Indian temple set.'],
    ['name' => 'Temple Jewellery with Pearl Drops', 'category' => 'jewellery_temple', 'price' => 7799, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t9.jpg', 'description' => 'Temple set with elegant pearl drops.'],
    ['name' => 'Premium Bridal Temple Layered Set', 'category' => 'jewellery_temple', 'price' => 9999, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t10.jpg', 'description' => 'Premium layered temple set for brides.'],

    // JEWELLERY - RECEPTION
    ['name' => 'Diamond Statement Reception Set', 'category' => 'jewellery_reception', 'price' => 8499, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r1.jpg', 'description' => 'Sparkling diamond statement set.'],
    ['name' => 'Layered Crystal Necklace Set', 'category' => 'jewellery_reception', 'price' => 7299, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r2.jpg', 'description' => 'Layered crystal necklace for reception.'],
    ['name' => 'Modern Pearl Choker Set', 'category' => 'jewellery_reception', 'price' => 6499, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r3.jpg', 'description' => 'Modern pearl choker for a chic look.'],
    ['name' => 'Rose Gold Reception Necklace', 'category' => 'jewellery_reception', 'price' => 7999, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r4.jpg', 'description' => 'Elegant rose gold necklace set.'],
    ['name' => 'Luxury Emerald Reception Set', 'category' => 'jewellery_reception', 'price' => 9199, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r5.jpg', 'description' => 'Luxurious emerald stones for reception.'],
    ['name' => 'Minimal Diamond Necklace Set', 'category' => 'jewellery_reception', 'price' => 5999, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r6.jpg', 'description' => 'Minimalist diamond necklace.'],
    ['name' => 'Silver Sparkle Reception Set', 'category' => 'jewellery_reception', 'price' => 6899, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r7.jpg', 'description' => 'Silver finish sparkling set.'],
    ['name' => 'Luxury Crystal Drop Necklace', 'category' => 'jewellery_reception', 'price' => 7799, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r8.jpg', 'description' => 'Crystal drop necklace for grand evenings.'],
    ['name' => 'Platinum Finish Necklace Set', 'category' => 'jewellery_reception', 'price' => 8999, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r9.jpg', 'description' => 'Premium platinum finish necklace.'],
    ['name' => 'Elegant Bridal Reception Set', 'category' => 'jewellery_reception', 'price' => 9499, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r10.jpg', 'description' => 'Elegant set for bridal reception.'],

    // DECOR - BACKDROP
    ['name' => 'Floral Wedding Backdrop', 'category' => 'decor_backdrop', 'price' => 15000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/b1.jpg', 'description' => 'Full floral stage backdrop for weddings.'],
    ['name' => 'Royal Mandap Backdrop', 'category' => 'decor_backdrop', 'price' => 18500, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd2.jpg', 'description' => 'Royal theme mandap backdrop.'],
    ['name' => 'Reception LED Backdrop', 'category' => 'decor_backdrop', 'price' => 12000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd3.jpg', 'description' => 'Modern LED backdrop for reception stages.'],
    ['name' => 'Pastel Floral Backdrop', 'category' => 'decor_backdrop', 'price' => 14000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd4.jpg', 'description' => 'Elegant pastel color floral arrangements.'],
    ['name' => 'Golden Palace Backdrop', 'category' => 'decor_backdrop', 'price' => 20000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd5.jpg', 'description' => 'Grand palace theme backdrop with gold accents.'],
    ['name' => 'Traditional South Indian Backdrop', 'category' => 'decor_backdrop', 'price' => 16500, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd6.jpg', 'description' => 'Traditional theme for South Indian weddings.'],
    ['name' => 'Crystal Curtain Backdrop', 'category' => 'decor_backdrop', 'price' => 13500, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd7.jpg', 'description' => 'Sparkling crystal curtains for a magical look.'],
    ['name' => 'Rustic Wooden Backdrop', 'category' => 'decor_backdrop', 'price' => 11000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd8.jpg', 'description' => 'Charming rustic wooden theme.'],
    ['name' => 'Garden Theme Backdrop', 'category' => 'decor_backdrop', 'price' => 14500, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd9.jpg', 'description' => 'Greenery and garden theme stage decor.'],
    ['name' => 'Rose Arch Backdrop', 'category' => 'decor_backdrop', 'price' => 17000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/bd10.jpg', 'description' => 'Beautiful rose arch design for stages.'],

    // DECOR - FURNITURE
    ['name' => 'Royal Wedding Sofa Set', 'category' => 'decor_furniture', 'price' => 8000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f1.jpg', 'description' => 'Grand sofa set for the main stage.'],
    ['name' => 'Luxury Golden Chairs', 'category' => 'decor_furniture', 'price' => 4500, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f2.jpg', 'description' => 'Elegant golden chairs for guests.'],
    ['name' => 'Wooden Rustic Chairs', 'category' => 'decor_furniture', 'price' => 3000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f3.jpg', 'description' => 'Simple and elegant rustic wooden chairs.'],
    ['name' => 'Round Banquet Tables', 'category' => 'decor_furniture', 'price' => 2500, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f4.jpg', 'description' => 'Premium round tables for banquet seating.'],
    ['name' => 'Vintage Lounge Sofa', 'category' => 'decor_furniture', 'price' => 7500, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f5.jpg', 'description' => 'Comfortable vintage sofa for lounge areas.'],
    ['name' => 'Engagement Stage Chairs', 'category' => 'decor_furniture', 'price' => 5000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f6.jpg', 'description' => 'Stylish chairs for engagement ceremonies.'],
    ['name' => 'Modern LED Coffee Table', 'category' => 'decor_furniture', 'price' => 6000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f7.jpg', 'description' => 'Illuminated coffee tables for a modern vibe.'],
    ['name' => 'Traditional Wooden Swing', 'category' => 'decor_furniture', 'price' => 9000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f8.jpg', 'description' => 'Beautiful wooden swing for mehdi/haldi.'],
    ['name' => 'Premium Stage Thrones', 'category' => 'decor_furniture', 'price' => 10000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f9.jpg', 'description' => 'King and queen style thrones for the stage.'],
    ['name' => 'Minimalist White Chairs', 'category' => 'decor_furniture', 'price' => 3500, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f10.jpg', 'description' => 'Clean and simple white chairs.'],

    // DECOR - FLORAL
    ['name' => 'Rose Stage Decoration', 'category' => 'decor_floral', 'price' => 12000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl1.jpg', 'description' => 'Red and white rose stage decor.'],
    ['name' => 'Marigold Traditional Decor', 'category' => 'decor_floral', 'price' => 9500, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl2.jpg', 'description' => 'Traditional marigold floral arrangements.'],
    ['name' => 'Pastel Floral Arch', 'category' => 'decor_floral', 'price' => 14000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl3.jpg', 'description' => 'Soft pastel arch for entrance or stage.'],
    ['name' => 'Jasmine Mandap Decor', 'category' => 'decor_floral', 'price' => 13500, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl4.jpg', 'description' => 'Fragrant jasmine flower decor for mandaps.'],
    ['name' => 'Luxury Orchid Setup', 'category' => 'decor_floral', 'price' => 18000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl5.jpg', 'description' => 'Premium orchid floral setup.'],
    ['name' => 'Sunflower Garden Decor', 'category' => 'decor_floral', 'price' => 11000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl6.jpg', 'description' => 'Bright sunflower theme for day events.'],
    ['name' => 'Lotus Theme Decoration', 'category' => 'decor_floral', 'price' => 15500, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl7.jpg', 'description' => 'Divine lotus theme floral decor.'],
    ['name' => 'Peony Stage Backdrop', 'category' => 'decor_floral', 'price' => 16000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl8.jpg', 'description' => 'Sweet peony floral backdrop.'],
    ['name' => 'White Lily Decor Setup', 'category' => 'decor_floral', 'price' => 10500, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl9.jpg', 'description' => 'Elegant white lily arrangements.'],
    ['name' => 'Royal Mixed Flower Stage', 'category' => 'decor_floral', 'price' => 19000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl10.jpg', 'description' => 'Multi-flower royal stage decoration.'],

    // DECOR - LIGHTING
    ['name' => 'Crystal Chandelier Lighting', 'category' => 'decor_lighting', 'price' => 12000, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l1.jpg', 'description' => 'Luxury crystal chandeliers for the venue.'],
    ['name' => 'Warm Fairy Light Setup', 'category' => 'decor_lighting', 'price' => 6000, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l2.jpg', 'description' => 'Cosy warm fairy lights for a magical vibe.'],
    ['name' => 'LED Stage Wash Lights', 'category' => 'decor_lighting', 'price' => 8500, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l3.jpg', 'description' => 'Professional LED wash lights for stage.'],
    ['name' => 'Outdoor Garden Lanterns', 'category' => 'decor_lighting', 'price' => 5500, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l4.jpg', 'description' => 'Charming lanterns for outdoor garden decor.'],
    ['name' => 'Premium Spotlights', 'category' => 'decor_lighting', 'price' => 9000, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l5.jpg', 'description' => 'High intensity spotlights for focus areas.'],
    ['name' => 'Hanging Edison Bulbs', 'category' => 'decor_lighting', 'price' => 4500, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l6.jpg', 'description' => 'Trendy Edison bulbs for a rustic look.'],
    ['name' => 'Mandap Focus Lighting', 'category' => 'decor_lighting', 'price' => 7500, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l7.jpg', 'description' => 'Special lighting for mandap ceremonies.'],
    ['name' => 'Color Changing LED Panels', 'category' => 'decor_lighting', 'price' => 10000, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l8.jpg', 'description' => 'Dynamic color changing LED stage panels.'],
    ['name' => 'Romantic Candle Light Setup', 'category' => 'decor_lighting', 'price' => 6800, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l9.jpg', 'description' => 'Romantic candle themed lighting.'],
    ['name' => 'Entrance Arch Lighting', 'category' => 'decor_lighting', 'price' => 7000, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l10.jpg', 'description' => 'Illuminated entrance archway.']
];

$stmt = $conn->prepare("INSERT INTO products (name, category, price, rental_days, main_image, description) VALUES (?, ?, ?, ?, ?, ?)");

$count = 0;
foreach ($products as $p) {
    $stmt->bind_param("ssiiss", $p['name'], $p['category'], $p['price'], $p['rental_days'], $p['main_image'], $p['description']);
    if ($stmt->execute()) {
        $count++;
    } else {
        echo "Error inserting " . $p['name'] . ": " . $conn->error . "\n";
    }
}

echo "Successfully inserted $count products.\n";

$stmt->close();
$conn->close();
?>
