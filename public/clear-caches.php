<?php
// public/clear-caches.php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$output = [];
$kernel->call('cache:clear', [], new Symfony\Component\Console\Output\BufferedOutput());
$kernel->call('route:clear', [], new Symfony\Component\Console\Output\BufferedOutput());
$kernel->call('config:clear', [], new Symfony\Component\Console\Output\BufferedOutput());
$kernel->call('view:clear', [], new Symfony\Component\Console\Output\BufferedOutput());

echo "• cache cleared\n• routes cleared\n• config cleared\n• views cleared";
