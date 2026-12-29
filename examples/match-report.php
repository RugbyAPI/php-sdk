<?php

// One match: the score, how it was scored, and both starting sides. Needs the Archive plan.
// Run: RUGBY_API_KEY=... php examples/match-report.php mt_2J3WBQA
declare(strict_types=1);

use RugbyApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$rugby = new Client();

$m = $rugby->matches->get($argv[1] ?? 'mt_2J3WBQA', ['lineups', 'timeline']);
echo "{$m['home']['name']} {$m['home']['score']} - {$m['away']['score']} {$m['away']['name']}\n";
echo "{$m['competition']['name']} {$m['season']['name']}, {$m['date']}\n\n";
foreach ($m['timeline'] as $e) {
    $side = $m[$e['side']]['name'];
    printf("%4s  %2s - %-2s  %-13s %s (%s)\n", $e['minute'] === null ? '' : "{$e['minute']}'", $e['score']['home'] ?? '', $e['score']['away'] ?? '', strtr($e['type'], '_', ' '), $e['player']['name'] ?? '', $side);
}
echo "\n";
foreach (array_slice($m['lineups']['home'], 0, 15) as $i => $p) {
    $q = $m['lineups']['away'][$i] ?? [];
    printf("%26s %3s   %-3s %s\n", $p['player']['name'] ?? '?', $p['shirt'] ?? '', $q['shirt'] ?? '', $q['player']['name'] ?? '');
}
