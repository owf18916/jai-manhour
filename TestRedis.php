<?php

require __DIR__.'/vendor/autoload.php';

$redis = new Predis\Client([
    'host' => env('REDIS_HOST'),
    'port' => env('REDIS_PORT'),
    'password' => env('REDIS_PASSWORD'),
]);

$redis->set('test_key', 'Hello from Laravel on Windows Server!');
$value = $redis->get('test_key');

echo "Retrieved value: " . $value . PHP_EOL;

$redis->del('test_key');

?>