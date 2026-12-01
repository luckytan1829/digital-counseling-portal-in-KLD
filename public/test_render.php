<?php
// Quick test: render the headcounselor page and extract the JS to check for syntax issues
session_start();
$_SESSION['user_id'] = 23;
$_SESSION['user_role'] = 'counselor';
$_SESSION['user_name'] = 'Head';

// Fetch the page via internal request
session_write_close(); // Release session lock so the curl request doesn't deadlock

$ch = curl_init('http://localhost/digital_guidance/public/headcounselor');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, session_name() . '=' . session_id());
$html = curl_exec($ch);
curl_close($ch);

// Extract the last <script> block (the main JS)
preg_match_all('/<script>(.*?)<\/script>/s', $html, $matches);
foreach ($matches[1] as $i => $js) {
    echo "=== Script block $i (first 200 chars) ===\n";
    echo substr($js, 0, 200) . "\n\n";
}

// Also check for PHP errors/warnings in output
if (preg_match('/(Fatal error|Parse error|Warning|Notice|Deprecated):/', $html, $errMatch)) {
    echo "!!! PHP ERROR FOUND: " . $errMatch[0] . "\n";
    // Find context around it
    $pos = strpos($html, $errMatch[0]);
    echo substr($html, max(0, $pos - 100), 300) . "\n";
} else {
    echo "No PHP errors found in output.\n";
}

// Check that the chart canvases exist
$chartIds = ['chart-requests-month', 'chart-concern-categories', 'chart-students-program', 
             'chart-weekly-sessions', 'chart-enrollment-status', 'chart-enrollment-course', 'chart-enrollment-year'];
foreach ($chartIds as $cid) {
    echo "Canvas '$cid': " . (strpos($html, $cid) !== false ? 'FOUND' : 'MISSING') . "\n";
}

echo "\nTotal HTML length: " . strlen($html) . " bytes\n";
