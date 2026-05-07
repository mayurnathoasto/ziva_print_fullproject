<?php
// Test 1: Basic connectivity via file_get_contents
echo "=== Test 1: PHP file_get_contents GET ===\n";
$context = stream_context_create(['http' => ['method' => 'GET', 'timeout' => 10]]);
$result = @file_get_contents('http://127.0.0.1:3000/health', false, $context);
echo $result ? "SUCCESS: $result\n" : "FAILED\n";
echo "\n";

// Test 2: POST via file_get_contents
echo "=== Test 2: PHP file_get_contents POST ===\n";
$body = json_encode(['fabricDocument' => ['width' => 100, 'height' => 100, 'objects' => []], 'formats' => 'png']);
$postCtx = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\nContent-Length: " . strlen($body),
        'content' => $body,
        'timeout' => 30,
    ]
]);
$result2 = @file_get_contents('http://127.0.0.1:3000/render', false, $postCtx);
echo $result2 ? "SUCCESS: $result2\n" : "FAILED (error: " . error_get_last()['message'] . ")\n";
echo "\n";

// Test 3: cURL
echo "=== Test 3: PHP cURL POST ===\n";
$ch = curl_init('http://127.0.0.1:3000/render');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $body,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_VERBOSE        => true,
]);
$result3 = curl_exec($ch);
$err = curl_error($ch);
$info = curl_getinfo($ch);
curl_close($ch);
echo $result3 ? "SUCCESS: $result3\n" : "FAILED cURL error: $err\n";
echo "Connect time: {$info['connect_time']}s, Total time: {$info['total_time']}s\n";
