<?php
// Simple script to list mysqli_query SQL strings in project PHP files
$root = __DIR__ . '/..';
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$queries = [];
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    if (substr($path, -4) !== '.php') continue;
    $content = file_get_contents($path);
    if (preg_match_all('/mysqli_query\s*\(\s*\$conn\s*,\s*("|\')(.*?)("|\')\s*\)/s', $content, $m, PREG_SET_ORDER)) {
        foreach ($m as $match) {
            $queries[] = [
                'file' => substr($path, strlen($root)+1),
                'query' => $match[2]
            ];
        }
    }
}
header('Content-Type: text/plain; charset=utf-8');
if (empty($queries)) {
    echo "No mysqli_query SQL strings found.\n";
    exit;
}
foreach ($queries as $q) {
    echo "File: {$q['file']}\n";
    echo "SQL: {$q['query']}\n";
    echo str_repeat('-',80) . "\n";
}
