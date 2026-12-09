<?php
$dir = __DIR__;
$cssFiles = glob($dir . "/*-detail.css");

foreach ($cssFiles as $file) {
    if (basename($file) == 'auth.css') continue;
    
    $content = file_get_contents($file);
    
    // Pattern to remove header/logo blocks
    // We want to be careful not to remove too much
    
    // Remove individual blocks that we know are in style.css
    $patterns = [
        '/\/\* HEADER \*\/.*?\.header\s*\{[^}]+\}/is',
        '/\.logo\s*\{[^}]+\}/is',
        '/\.logo\s+span\s*\{[^}]+\}/is',
        '/\.breadcrumb\s*\{[^}]+\}/is' // Breadcrumb might also be in style.css or needed here? 
                                       // Actually style.css doesn't have breadcrumb.
    ];
    
    $updatedContent = $content;
    foreach ($patterns as $pattern) {
        $updatedContent = preg_replace($pattern, '', $updatedContent);
    }
    
    if ($updatedContent !== $content) {
        file_put_contents($file, $updatedContent);
        echo "Cleaned up CSS in: " . basename($file) . "\n";
    }
}
?>
