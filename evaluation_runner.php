<?php
// evaluation_runner.php

$queries_file = __DIR__ . '/database/queries.jsonl';
$responses_file = __DIR__ . '/database/responses.jsonl';

file_put_contents($responses_file, ''); // Clear previous responses

$queries = file($queries_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($queries as $query_json) {
    $query = json_decode($query_json, true);
    $endpoint = $query['endpoint'];
    $payload = $query['payload'];
    
    $url = 'http://localhost/' . $endpoint . '.php';

    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($payload),
            'follow_location' => 0, // Do not follow redirects to capture location header
            'ignore_errors' => true, // capture http status codes like 302
        ],
    ];
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    // Get headers
    $headers = $http_response_header;
    $response_headers = [];
    foreach ($headers as $header) {
        $parts = explode(':', $header, 2);
        if (count($parts) === 2) {
            $response_headers[trim($parts[0])] = trim($parts[1]);
        } else {
            $response_headers[] = $header;
        }
    }
    
    $response_data = [
        'status_code' => $response_headers[0] ?? 'N/A',
        'headers' => $response_headers,
        'body' => $result
    ];

    file_put_contents($responses_file, json_encode($response_data) . PHP_EOL, FILE_APPEND);
}

echo "Evaluation runner finished. Responses saved to " . $responses_file . PHP_EOL;
