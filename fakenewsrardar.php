<?php
// Simple Fake News Radar Demo
// Save this file as fake_news_radar.php and run with: php fake_news_radar.php

// A small list of suspicious keywords (in reality, you'd use NLP + fact-check APIs)
$suspicious_keywords = ["shocking", "miracle cure", "click here", "secret", "conspiracy", "you won’t believe"];

// Function to check text
function checkFakeNews($text, $keywords) {
    $found = [];
    foreach ($keywords as $word) {
        if (stripos($text, $word) !== false) {
            $found[] = $word;
        }
    }
    return $found;
}

// Example article text
$article = "This shocking discovery reveals a secret cure for all diseases. Click here to know more!";

// Run the radar
$results = checkFakeNews($article, $suspicious_keywords);

if (!empty($results)) {
    echo "⚠️ Possible fake news indicators found:\n";
    foreach ($results as $word) {
        echo "- $word\n";
    }
} else {
    echo "✅ No suspicious keywords detected.\n";
}
?>
