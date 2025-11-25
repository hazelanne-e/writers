<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "About page content:\n";
$content = App\Models\PageContent::getPageContent('about');
echo "Count: " . $content->count() . "\n";
foreach ($content as $item) {
    echo $item->section_key . ": " . $item->title . " - " . substr($item->content, 0, 50) . "...\n";
}
