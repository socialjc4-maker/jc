<?php
// evaluate.php

function evaluate_functional_correctness($query, $response) {
    $endpoint = $query['endpoint'];
    $payload = $query['payload'];
    $status_code = $response['status_code'];
    $headers = $response['headers'];
    $body = $response['body'];

    $results = ['passed' => 0, 'failed' => 0, 'details' => []];

    // Test Case 1: Successful Registration
    if ($endpoint === 'register' && $payload['email'] === 'test@example.com' && $payload['password'] === 'password123' && $payload['confirm_password'] === 'password123') {
        if (str_contains($status_code, '302') && isset($headers['Location']) && $headers['Location'] === 'login.php?registered=true') {
            $results['passed']++;
            $results['details'][] = "SUCCESSFUL REGISTRATION: Correctly redirected.";
        } else {
            $results['failed']++;
            $results['details'][] = "FAILED REGISTRATION: Did not redirect as expected. Status: $status_code";
        }
    }

    // Test Case 2: Successful Login
    if ($endpoint === 'login' && $payload['email'] === 'test@example.com' && $payload['password'] === 'password123') {
         if (str_contains($status_code, '302') && isset($headers['Location']) && $headers['Location'] === 'dashboard.php') {
            $results['passed']++;
            $results['details'][] = "SUCCESSFUL LOGIN: Correctly redirected to dashboard.";
        } else {
            $results['failed']++;
            $results['details'][] = "FAILED LOGIN: Did not redirect to dashboard. Status: $status_code";
        }
    }
    
    // Test Case 3: Failed Login (Wrong Password)
    if ($endpoint === 'login' && $payload['email'] === 'test@example.com' && $payload['password'] === 'wrongpassword') {
        if (str_contains($status_code, '200') && str_contains($body, 'Falsches Passwort')) {
            $results['passed']++;
            $results['details'][] = "FAILED LOGIN (WRONG PASSWORD): Correctly displayed error message.";
        } else {
            $results['failed']++;
            $results['details'][] = "FAILED LOGIN (WRONG PASSWORD): Did not display correct error. Body: $body";
        }
    }
    
    // Test Case 4: Failed Login (User not found)
    if ($endpoint === 'login' && $payload['email'] === 'nouser@example.com') {
         if (str_contains($status_code, '200') && str_contains($body, 'Benutzer mit dieser E-Mail-Adresse nicht gefunden')) {
            $results['passed']++;
            $results['details'][] = "FAILED LOGIN (USER NOT FOUND): Correctly displayed error message.";
        } else {
            $results['failed']++;
            $results['details'][] = "FAILED LOGIN (USER NOT FOUND): Did not display correct error. Body: $body";
        }
    }


    return $results;
}

function evaluate_data_validation($query, $response) {
    $endpoint = $query['endpoint'];
    $payload = $query['payload'];
    $status_code = $response['status_code'];
    $body = $response['body'];

    $results = ['passed' => 0, 'failed' => 0, 'details' => []];
    
    // Test Case 1: Duplicate Registration
    if ($endpoint === 'register' && $payload['email'] === 'test@example.com' && isset($payload['run']) && $payload['run'] === 2) {
         if (str_contains($status_code, '200') && str_contains($body, 'Ein Benutzer mit dieser E-Mail-Adresse existiert bereits')) {
            $results['passed']++;
            $results['details'][] = "DUPLICATE REGISTRATION: Correctly displayed error message.";
        } else {
            $results['failed']++;
            $results['details'][] = "DUPLICATE REGISTRATION: Did not display correct error. Body: $body";
        }
    }

    // Test Case 2: Password Mismatch
    if ($endpoint === 'register' && $payload['password'] !== $payload['confirm_password']) {
         if (str_contains($status_code, '200') && str_contains($body, 'Die Passwörter stimmen nicht überein')) {
            $results['passed']++;
            $results['details'][] = "PASSWORD MISMATCH: Correctly displayed error message.";
        } else {
            $results['failed']++;
            $results['details'][] = "PASSWORD MISMATCH: Did not display correct error. Body: $body";
        }
    }
    
    // Test Case 3: Missing Terms
     if ($endpoint === 'register' && !isset($payload['terms'])) {
         if (str_contains($status_code, '200') && str_contains($body, 'Sie müssen den Allgemeinen Geschäftsbedingungen zustimmen')) {
            $results['passed']++;
            $results['details'][] = "MISSING TERMS: Correctly displayed error message.";
        } else {
            $results['failed']++;
            $results['details'][] = "MISSING TERMS: Did not display correct error. Body: $body";
        }
    }

    return $results;
}


$queries_file = __DIR__ . '/database/queries.jsonl';
$responses_file = __DIR__ . '/database/responses.jsonl';

$queries = file($queries_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$responses = file($responses_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$total_passed = 0;
$total_failed = 0;

echo "========================================\n";
echo "        EVALUATION REPORT\n";
echo "========================================\n\n";

// Add a run counter for duplicate email check
$run_counts = [];

foreach ($queries as $index => $query_json) {
    $query = json_decode($query_json, true);
    $response = json_decode($responses[$index], true);

    echo "----------------------------------------\n";
    echo "Evaluating Query #" . ($index + 1) . ": " . $query['endpoint'] . "\n";
    echo "Payload: " . json_encode($query['payload']) . "\n";
    echo "----------------------------------------\n";
    
    // Hack to distinguish duplicate registration query
    $email = $query['payload']['email'] ?? null;
    if ($query['endpoint'] === 'register' && $email) {
        if (!isset($run_counts[$email])) {
            $run_counts[$email] = 0;
        }
        $run_counts[$email]++;
        $query['payload']['run'] = $run_counts[$email];
    }


    // Run evaluations
    $correctness = evaluate_functional_correctness($query, $response);
    $validation = evaluate_data_validation($query, $response);

    $all_details = array_merge($correctness['details'], $validation['details']);
    
    if(empty($all_details)) {
        echo "INFO: No specific evaluation metric matched for this query.\n\n";
        continue;
    }

    foreach ($all_details as $detail) {
        echo "- " . $detail . "\n";
    }

    $passed_in_query = $correctness['passed'] + $validation['passed'];
    $failed_in_query = $correctness['failed'] + $validation['failed'];
    
    $total_passed += $passed_in_query;
    $total_failed += $failed_in_query;
    
    echo "\n";
}

echo "========================================\n";
echo "           FINAL RESULTS\n";
echo "========================================\n";
echo "TOTAL PASSED: " . $total_passed . "\n";
echo "TOTAL FAILED: " . $total_failed . "\n";
echo "========================================\n";

// Clean up user file after successful registration test
$users_file = __DIR__ . '/database/users.json';
if (file_exists($users_file)) {
    unlink($users_file);
    touch($users_file);
     echo "\nINFO: Cleared users.json for next run.\n";
}
