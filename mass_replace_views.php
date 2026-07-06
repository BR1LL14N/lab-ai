<?php

$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

$replacements = [
    'Lab-RPL' => 'Lab-AI',
    'Lab-rpl' => 'Lab-ai',
    'LAB RPL' => 'LAB AI',
    'LabRPL' => 'Lab AI',
    'labrpl' => 'labai',
    'Lab RPL' => 'Lab AI',
    'RPL ITATS' => 'AI ITATS',
    'RPL' => 'AI', // this might be risky, but we want to change as much as possible for branding
];

$count = 0;
foreach($files as $file) {
    $filePath = $file[0];
    $content = file_get_contents($filePath);
    
    // Do str_ireplace or case sensitive replacements?
    // Let's do exact replacements first
    $newContent = str_replace(array_keys($replacements), array_values($replacements), $content);
    
    if ($content !== $newContent) {
        file_put_contents($filePath, $newContent);
        echo "Updated: " . $filePath . "\n";
        $count++;
    }
}
echo "Total files updated: $count\n";
