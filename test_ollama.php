<?php

// Configuration
$ollamaUrl = 'jusport2026.ju.edu.et:11434/api/generate';
$model = 'gemini-3-flash-preview:cloud'; // Ensure you have pulled this model: 'ollama pull llama3'
$prompt = 'Why is the sky blue? Answer in one sentence.';

// Data payload
$data = [
    'model' => $model,
    'prompt' => $prompt,
    'stream' => false, // Set to false for a single easy-to-read response
];

// Initialize cURL
$ch = curl_init($ollamaUrl);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

// Execute and handle response
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    $decoded = json_decode($response, true);

    if (isset($decoded['response'])) {
        echo "--- AI Response ---\n";
        echo $decoded['response'] . "\n";
    } else {
        echo "Unexpected response format:\n";
        print_r($decoded);
    }
}

curl_close($ch);
