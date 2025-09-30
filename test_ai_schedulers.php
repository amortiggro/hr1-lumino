<?php

// Test script for AI Schedulers
// Run this with: php test_ai_schedulers.php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Http;

echo "Testing AI Scheduler API...\n";

// Test the AI scheduler API endpoint
try {
    $response = Http::post('http://localhost:5000/schedule', [
        'prompt' => 'Schedule an INTERVIEW for applicant John Doe on 2025-09-05 at 3:00 PM.'
    ]);

    if ($response->successful()) {
        echo "✅ AI API is responding successfully!\n";
        echo "Response: " . $response->body() . "\n";
    } else {
        echo "⚠️ AI API returned status: " . $response->status() . "\n";
        echo "Response: " . $response->body() . "\n";
    }
} catch (Exception $e) {
    echo "❌ Error connecting to AI API: " . $e->getMessage() . "\n";
    echo "This is expected if the AI API server is not running.\n";
    echo "The Laravel application will still work with fallback scheduling.\n";
}

echo "\nAI Scheduler test completed!\n";





