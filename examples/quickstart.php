<?php

// The latest rugby results and the next week's fixtures. Works on the free key.
// Run: RUGBY_API_KEY=... php examples/quickstart.php
declare(strict_types=1);

use RugbyApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$rugby = new Client();

echo "Results\n";
foreach ($rugby->matches->results() as $m) {
    echo "  {$m['date']}  {$m['home']['name']} ", $m['home']['score'] ?? '-', ' - ', $m['away']['score'] ?? '-', " {$m['away']['name']}, {$m['competition']['name']}\n";
}
echo "\nFixtures\n";
foreach ($rugby->matches->fixtures(7) as $m) {
    echo "  {$m['date']}  {$m['home']['name']} v {$m['away']['name']}, {$m['competition']['name']}\n";
}
