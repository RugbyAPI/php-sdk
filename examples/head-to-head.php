<?php

// Two teams' record against each other, and the form of both. Needs the Archive plan.
// Run: RUGBY_API_KEY=... php examples/head-to-head.php bristol harlequins
declare(strict_types=1);

use RugbyApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$rugby = new Client();

$names = count($argv) > 2 ? [$argv[1], $argv[2]] : ['bristol', 'harlequins'];
$teams = array_map(function (string $name) use ($rugby): array {
    foreach ($rugby->archive->search($name) as $f) {
        if ($f['type'] === 'team') {
            return $f;
        }
    }
    throw new RuntimeException("No team found for $name");
}, $names);

$meetings = $rugby->teams->headToHead($teams[0]['id'], $teams[1]['id']);
$s = $meetings->meta['summary'];
echo "{$teams[0]['name']} {$s['team_a_wins']} - {$s['team_b_wins']} {$teams[1]['name']}, {$s['draws']} drawn\n\n";
foreach (array_slice($meetings->rows(), 0, 10) as $m) {
    echo "{$m['date']}  {$m['home']['name']} ", $m['home']['score'] ?? '-', ' - ', $m['away']['score'] ?? '-', " {$m['away']['name']}\n";
}
echo "\n";
foreach ($teams as $t) {
    echo "{$t['name']}  ", $rugby->teams->form($t['id'], last: 10)->meta['form'], "\n";
}
