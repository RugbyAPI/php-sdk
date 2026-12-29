<?php

// The current league table of a competition. Works on the free key.
// Run: RUGBY_API_KEY=... php examples/league-table.php premiership
declare(strict_types=1);

use RugbyApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$rugby = new Client();

$name = $argv[1] ?? 'premiership';
$found = array_values(array_filter($rugby->archive->search($name)->rows(), fn ($f) => $f['type'] === 'competition'));
if (!$found) {
    exit("No competition found for $name\n");
}
// The one with exactly that name comes first.
usort($found, fn ($a, $b) => (int) (strcasecmp($a['name'], $name) !== 0) <=> (int) (strcasecmp($b['name'], $name) !== 0));

$seasons = $rugby->competitions->seasons($found[0]['id'])->rows();
$season = current(array_filter($seasons, fn ($s) => $s['current'])) ?: $seasons[0];
echo "{$found[0]['name']} {$season['name']}\n\n";
printf("%3s  %-24s %3s %3s %3s %3s %5s %4s\n", '', '', 'P', 'W', 'D', 'L', 'PD', 'Pts');
foreach ($rugby->seasons->standings($season['id']) as $r) {
    printf("%3s  %-24s %3s %3s %3s %3s %5s %4s\n", $r['pos'], $r['team']['name'], $r['p'], $r['w'], $r['d'], $r['l'], $r['pd'], $r['pts']);
}
