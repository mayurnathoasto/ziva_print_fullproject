<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$json = '{"fabricDocument":{"width":600,"height":400,"objects":[{"type":"i-text","text":"Your Design Here","left":200,"top":150,"fill":"#333333","fontFamily":"Arial","fontSize":30}]},"formats":"pdf,png"}';
$response = Illuminate\Support\Facades\Http::withBody($json, 'application/json')->post('http://127.0.0.1:3000/render');
echo $response->body();
