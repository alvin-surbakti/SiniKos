<?php

$url = 'http://127.0.0.1:8000/kos/1';

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 10,
    ]
]);

$response = file_get_contents($url, false, $context);

if ($response === false) {
    echo "Failed to get response from $url\n";
    exit(1);
}

echo "Successfully got response from $url\n";

if (strpos($response, 'Kos Putra Fahri') !== false) {
    echo "✓ Kos name 'Kos Putra Fahri' found in response\n";
} else {
    echo "✗ Kos name 'Kos Putra Fahri' NOT found in response\n";
}

if (strpos($response, 'Rating & Ulasan') !== false) {
    echo "✓ Rating section found in response\n";
} else {
    echo "✗ Rating section NOT found in response\n";
}

if (strpos($response, 'Belum ada ulasan untuk kos ini') !== false) {
    echo "✓ No reviews message found (expected for kos with no reviews)\n";
} else {
    echo "✗ No reviews message NOT found\n";
}

echo "\nResponse length: " . strlen($response) . " characters\n";
