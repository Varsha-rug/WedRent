<?php
$dir = __DIR__;
$files = glob($dir . "/*.html");

foreach ($files as $file) {
    if (basename($file) == 'google_sim.html' || basename($file) == 'auth.html') continue;
    
    $content = file_get_contents($file);
    
    // If it has our common header but NOT style.css
    if (strpos($content, '<header class="header">') !== false && strpos($content, 'href="style.css') === false) {
        // Find where to insert (before existing CSS)
        $insertion = '    <link rel="stylesheet" href="style.css?v=2">' . "\n";
        
        $updatedContent = preg_replace('/(<link rel="stylesheet" href="[^"]+-detail.css[^"]+">)/i', $insertion . '    $1', $content);
        
        if ($updatedContent !== $content) {
            file_put_contents($file, $updatedContent);
            echo "Added style.css to: " . basename($file) . "\n";
        }
    }
}
?>
