<?php
$files = glob("*.html");

$newNav = '<ul class="nav">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="cart.html">Cart</a></li>
                    <li><a href="wishlist.html">Wishlist</a></li>
                    <li><a href="account.html">My Account</a></li>
                    <li><a href="#" class="logout">Logout</a></li>
                </ul>';

foreach ($files as $file) {
    if ($file === 'cart.html' || $file === 'account.html' || $file === 'index.html') {
        // We handle index.html separately since it has nav-btn class
    }
    
    $content = file_get_contents($file);
    // Use regex to replace everything between <ul class="nav"> and </ul>
    $pattern = '/<ul class="nav">.*?<\/ul>/s';
    
    if (preg_match($pattern, $content)) {
        $newContent = preg_replace($pattern, $newNav, $content);
        file_put_contents($file, $newContent);
        echo "Updated $file\n";
    }
}
?>
