<?php
include "config.php";

// Clear existing products to ensure a clean, consistent state
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE products");
$conn->query("TRUNCATE TABLE cart"); // Clear cart too as product IDs will change
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$all_products = [
    // --- JEWELLERY ---
    // Bridal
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

    // Kundan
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

    // Temple
    ['name' => 'Classic Temple Nakshi Set', 'category' => 'jewellery_temple', 'price' => 5500, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t1.jpg', 'description' => 'Traditional Nakshi work temple jewellery.'],
    ['name' => 'Antique Gold Temple Lakshmi Set', 'category' => 'jewellery_temple', 'price' => 6200, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t2.jpg', 'description' => 'Beautiful Lakshmi motif temple set.'],
    ['name' => 'Kemp Stone Temple Haar', 'category' => 'jewellery_temple', 'price' => 4800, 'rental_days' => 3, 'main_image' => 'images/jewellery/temple/t3.jpg', 'description' => 'Vibrant Kemp stone studded long haar.'],

    // Reception
    ['name' => 'Modern Diamond Finish Set', 'category' => 'jewellery_reception', 'price' => 4200, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r1.jpg', 'description' => 'Sleek diamond finish set for reception parties.'],
    ['name' => 'Rose Gold Cocktail Set', 'category' => 'jewellery_reception', 'price' => 3800, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r2.jpg', 'description' => 'Elegant rose gold set with American diamonds.'],
    ['name' => 'Sapphire Blue Statement Neckpiece', 'category' => 'jewellery_reception', 'price' => 4500, 'rental_days' => 3, 'main_image' => 'images/jewellery/reception/r3.jpg', 'description' => 'Stunning sapphire blue statement set.'],

    // --- BRIDAL WEAR ---
    // Lehenga
    ['name' => 'Royal Red Bridal Lehenga', 'category' => 'lehenga', 'price' => 18000, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga1.jpg', 'description' => 'Premium silk bridal lehenga perfect for weddings.'],
    ['name' => 'Aqua Blue Designer Lehenga', 'category' => 'lehenga', 'price' => 14500, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga2.jpg', 'description' => 'Elegant aqua blue designer lehenga with light embroidery.'],
    ['name' => 'Maroon Velvet Wedding Lehenga', 'category' => 'lehenga', 'price' => 16000, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga3.jpg', 'description' => 'Luxurious maroon velvet lehenga for weddings.'],
    ['name' => 'Ivory Gold Bridal Lehenga', 'category' => 'lehenga', 'price' => 17500, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga4.jpg', 'description' => 'Classic ivory gold lehenga with subtle gold embroidery.'],
    ['name' => 'Pastel Pink Reception Lehenga', 'category' => 'lehenga', 'price' => 9000, 'rental_days' => 2, 'main_image' => 'images/bridal/lehenga/lehenga5.jpg', 'description' => 'Soft pastel pink lehenga for receptions.'],
    ['name' => 'Bottle Green Silk Lehenga', 'category' => 'lehenga', 'price' => 13500, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga6.jpg', 'description' => 'Vibrant bottle green silk lehenga.'],
    ['name' => 'Mustard Yellow Festive Lehenga', 'category' => 'lehenga', 'price' => 7500, 'rental_days' => 2, 'main_image' => 'images/bridal/lehenga/lehenga7.webp', 'description' => 'Bright mustard yellow lehenga perfect for festive celebrations.'],
    ['name' => 'Peacock Blue Embroidered Lehenga', 'category' => 'lehenga', 'price' => 12000, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga8.avif', 'description' => 'Peacock blue lehenga with heavy embroidery.'],
    ['name' => 'Wine Purple Bridal Lehenga', 'category' => 'lehenga', 'price' => 15500, 'rental_days' => 3, 'main_image' => 'images/bridal/lehenga/lehenga9.jpg', 'description' => 'Rich wine purple bridal lehenga with traditional motifs.'],
    ['name' => 'Classic Beige Zari Lehenga', 'category' => 'lehenga', 'price' => 6500, 'rental_days' => 2, 'main_image' => 'images/bridal/lehenga/lehenga10.jpg', 'description' => 'Elegant beige lehenga with subtle zari detailing.'],

    // Gown
    ['name' => 'Emerald Green Evening Gown', 'category' => 'gown', 'price' => 12000, 'rental_days' => 3, 'main_image' => 'images/gowns/gown1.jpg', 'description' => 'Emerald Green Evening Gown, Satin fabric, Evening Party.'],
    ['name' => 'Royal Blue Designer Gown', 'category' => 'gown', 'price' => 15000, 'rental_days' => 3, 'main_image' => 'images/gowns/gown2.jpg', 'description' => 'Royal Blue Designer Gown, Georgette fabric, Reception.'],
    ['name' => 'Blush Pink Party Gown', 'category' => 'gown', 'price' => 10000, 'rental_days' => 2, 'main_image' => 'images/gowns/gown3.jpg', 'description' => 'Blush Pink Party Gown, Net fabric, Cocktail Party.'],
    ['name' => 'Midnight Black Ball Gown', 'category' => 'gown', 'price' => 16000, 'rental_days' => 3, 'main_image' => 'images/gowns/gown4.jpg', 'description' => 'Midnight Black Ball Gown, Velvet fabric, Gala.'],
    ['name' => 'Ivory Lace Evening Gown', 'category' => 'gown', 'price' => 14500, 'rental_days' => 3, 'main_image' => 'images/gowns/gown5.jpg', 'description' => 'Ivory Lace Evening Gown, Lace fabric, Wedding Reception.'],

    // Saree
    ['name' => 'Red Banarasi Silk Saree', 'category' => 'saree', 'price' => 8500, 'rental_days' => 3, 'main_image' => 'images/sarees/saree1.jpg', 'description' => 'Elegant red Banarasi silk saree.'],
    ['name' => 'Royal Blue Chiffon Saree', 'category' => 'saree', 'price' => 6500, 'rental_days' => 2, 'main_image' => 'images/sarees/saree2.jpg', 'description' => 'Flowy royal blue chiffon saree.'],
    ['name' => 'Golden Sequin Saree', 'category' => 'saree', 'price' => 9500, 'rental_days' => 3, 'main_image' => 'images/sarees/saree4.jpg', 'description' => 'Shimmering golden sequin saree.'],

    // Sharara
    ['name' => 'Royal Blue Embroidered Sharara', 'category' => 'sharara', 'price' => 12500, 'rental_days' => 3, 'main_image' => 'images/shararas/s1.jpg', 'description' => 'Elegant sharara with intricate embroidery.'],
    ['name' => 'Maroon Velvet Party Sharara', 'category' => 'sharara', 'price' => 15000, 'rental_days' => 3, 'main_image' => 'images/shararas/s2.jpg', 'description' => 'Luxurious velvet sharara with gold zari detailing.'],
    ['name' => 'Red Bridal Sharara', 'category' => 'sharara', 'price' => 17000, 'rental_days' => 3, 'main_image' => 'images/shararas/s9.jpg', 'description' => 'Classic red bridal sharara with heavy embroidery.'],

    // --- GROOM WEAR ---
    // Kurta
    ['name' => 'Royal White Wedding Kurta', 'category' => 'kurta', 'price' => 4999, 'rental_days' => 3, 'main_image' => 'images/groom/kurta/kurta1.jpg', 'description' => 'Elegant white cotton silk kurta.'],
    ['name' => 'Mustard Festive Kurta', 'category' => 'kurta', 'price' => 3999, 'rental_days' => 3, 'main_image' => 'images/groom/kurta/kurta2.jpg', 'description' => 'Vibrant mustard kurta perfect for haldi.'],
    ['name' => 'Emerald Green Designer Kurta', 'category' => 'kurta', 'price' => 5499, 'rental_days' => 3, 'main_image' => 'images/groom/kurta/kurta3.jpg', 'description' => 'Stylish emerald green kurta with subtle embroidery.'],

    // Sherwani
    ['name' => 'Royal Maroon Sherwani', 'category' => 'sherwani', 'price' => 16999, 'rental_days' => 3, 'main_image' => 'images/groom/sherwani/sherwani3.jpg', 'description' => 'Premium silk sherwani with hand embroidery.'],
    ['name' => 'Ivory Designer Sherwani', 'category' => 'sherwani', 'price' => 14999, 'rental_days' => 3, 'main_image' => 'images/groom/sherwani/sherwani2.jpg', 'description' => 'Elegant ivory sherwani with intricate detailing.'],
    ['name' => 'Gold Embroidered Sherwani', 'category' => 'sherwani', 'price' => 18499, 'rental_days' => 3, 'main_image' => 'images/groom/sherwani/sherwani1.jpg', 'description' => 'Luxurious gold brocade sherwani.'],

    // Suit
    ['name' => 'Classic Black Tuxedo Suit', 'category' => 'suit', 'price' => 12999, 'rental_days' => 3, 'main_image' => 'images/groom/suit/suit4.jpg', 'description' => 'Elegant black tuxedo suit.'],
    ['name' => 'Royal Navy Blue Coat Suit', 'category' => 'suit', 'price' => 11499, 'rental_days' => 3, 'main_image' => 'images/groom/suit/suit5.jpg', 'description' => 'Sophisticated navy blue coat suit.'],
    ['name' => 'Charcoal Grey Designer Suit', 'category' => 'suit', 'price' => 10999, 'rental_days' => 3, 'main_image' => 'images/groom/suit/suit6.jpg', 'description' => 'Modern charcoal grey suit.'],

    // --- EVENT ESSENTIALS ---
    // Dining
    ['name' => 'Round Dining Table (8 Seater)', 'category' => 'essentials_dining', 'price' => 800, 'rental_days' => 1, 'main_image' => 'images/event/dining/d1.jpg', 'description' => 'Spacious round dining table.'],
    ['name' => 'Premium Buffet Counter Setup', 'category' => 'essentials_dining', 'price' => 3000, 'rental_days' => 1, 'main_image' => 'images/event/dining/d6.jpg', 'description' => 'Luxury buffet counter.'],
    ['name' => 'Gold Cutlery Set', 'category' => 'essentials_dining', 'price' => 500, 'rental_days' => 1, 'main_image' => 'images/event/dining/d4.jpg', 'description' => 'Premium gold cutlery for dinner.'],

    // Flooring
    ['name' => 'Red Carpet Walkway', 'category' => 'essentials_flooring', 'price' => 150, 'rental_days' => 1, 'main_image' => 'images/event/flooring/f1.jpg', 'description' => 'Classic red carpet walkway.'],
    ['name' => 'LED Dance Floor', 'category' => 'essentials_flooring', 'price' => 8000, 'rental_days' => 1, 'main_image' => 'images/event/flooring/f8.jpg', 'description' => 'Illuminated LED dance floor.'],
    ['name' => 'White Marquee Carpet', 'category' => 'essentials_flooring', 'price' => 300, 'rental_days' => 1, 'main_image' => 'images/event/flooring/f3.jpg', 'description' => 'Premium white carpet for events.'],

    // Seating
    ['name' => 'VIP Sofa Seating', 'category' => 'essentials_seating', 'price' => 2500, 'rental_days' => 1, 'main_image' => 'images/event/seating/s4.jpg', 'description' => 'Luxury sofa seating arrangement.'],
    ['name' => 'Premium Wedding Throne Chairs', 'category' => 'essentials_seating', 'price' => 4000, 'rental_days' => 1, 'main_image' => 'images/event/seating/s5.jpg', 'description' => 'Royal throne chairs for bride and groom.'],
    ['name' => 'Crossback Wooden Chairs', 'category' => 'essentials_seating', 'price' => 150, 'rental_days' => 1, 'main_image' => 'images/event/seating/s2.jpg', 'description' => 'Elegant wooden chairs for guest seating.'],

    // --- DECOR ---
    ['name' => 'Floral Wedding Backdrop', 'category' => 'decor_backdrop', 'price' => 15000, 'rental_days' => 1, 'main_image' => 'images/decor/backdrop/b1.jpg', 'description' => 'Full floral stage backdrop.'],
    ['name' => 'Royal Wedding Sofa Set', 'category' => 'decor_furniture', 'price' => 8000, 'rental_days' => 1, 'main_image' => 'images/decor/furniture/f1.jpg', 'description' => 'Grand sofa set for the main stage.'],
    ['name' => 'Rose Stage Decoration', 'category' => 'decor_floral', 'price' => 12000, 'rental_days' => 1, 'main_image' => 'images/decor/floral/fl1.jpg', 'description' => 'Red and white rose stage decor.'],
    ['name' => 'Crystal Chandelier Lighting', 'category' => 'decor_lighting', 'price' => 12000, 'rental_days' => 1, 'main_image' => 'images/decor/lighting/l1.jpg', 'description' => 'Luxury crystal chandeliers.']
];

$stmt = $conn->prepare("INSERT INTO products (name, category, price, rental_days, main_image, description) VALUES (?, ?, ?, ?, ?, ?)");

$count = 0;
foreach ($all_products as $p) {
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssiiss", $p['name'], $p['category'], $p['price'], $p['rental_days'], $p['main_image'], $p['description']);
    if ($stmt->execute()) {
        $count++;
    } else {
        echo "Error inserting " . $p['name'] . ": " . $stmt->error . "\n";
    }
}

echo "Successfully inserted $count products across all categories.\n";

$stmt->close();
$conn->close();
?>
