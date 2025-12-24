<?php
// Simple CLI test to POST sample data to the form and verify response (thank you page or success message)
// Usage: php test_submit.php --url=http://localhost/testing/first/index.php [--email=test@example.com] [--db-user=root --db-pass= --db-name=php_practice]

$options = getopt('', ['url::', 'email::', 'db-user::', 'db-pass::', 'db-name::']);
$url = $options['url'] ?? 'http://localhost/testing/first/index.php';
$email = $options['email'] ?? 'test+' . time() . '@example.com';
$dbUser = $options['db-user'] ?? null;
$dbPass = $options['db-pass'] ?? null;
$dbName = $options['db-name'] ?? null;

echo "Testing POST to: $url\n";

$post = [
    'name' => 'Automated Test',
    'age' => '30',
    'gender' => 'Other',
    'email' => $email,
    'phone' => '1234567890',
    'desc' => 'This is an automated test.'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
// Add a short timeout so tests complete quickly
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$err = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
curl_close($ch);

if ($err) {
    echo "cURL error: $err\n";
    exit(2);
}

echo "HTTP status: $httpCode\n";
echo "Final URL: $finalUrl\n";

$passed = false;
if (stripos($finalUrl, 'thankyou.php') !== false || stripos($response, 'Thank you') !== false || stripos($response, 'Thanks for submitting') !== false) {
    echo "Response indicates success (thank you page or message found).\n";
    $passed = true;
} else {
    echo "No thank-you indication found in response.\n";
}

// Optional DB verification
if ($dbUser !== null && $dbName !== null) {
    echo "Verifying DB insertion in $dbName (user: $dbUser)...\n";
    $mysqli = new mysqli('127.0.0.1', $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        echo "DB connect failed: " . $mysqli->connect_error . "\n";
    } else {
        $stmt = $mysqli->prepare('SELECT `Name`,`Email`,`Phone`,`Other` FROM `trip` WHERE `Email` = ? ORDER BY `DT` DESC LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            echo "DB entry found for email $email.\n";
            $passed = $passed && true;
        } else {
            echo "No DB entry found for $email.\n";
            $passed = false;
        }
        $stmt->close();
        $mysqli->close();
    }
}

echo $passed ? "TEST PASSED\n" : "TEST FAILED\n";
exit($passed ? 0 : 1);
