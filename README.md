# Rugby API: PHP client

The official PHP client for the [Rugby API](https://rugbyapi.com): rugby union results since 1871, sevens and rugby league, with fixtures, lineups, scoring timelines, league tables, teams, players, ratings and analytics.

[Website](https://rugbyapi.com) · [Documentation](https://rugbyapi.com/documentation) · [Get a free key](https://rugbyapi.com/documentation/free-key) · [Plans](https://rugbyapi.com/pricing) · [Support](https://rugbyapi.com/support)

```php
require 'vendor/autoload.php';

$rugby = new RugbyApi\Client('your key');

foreach ($rugby->matches->results() as $m) {
    echo "{$m['competition']['name']}: {$m['home']['name']} {$m['home']['score']}-{$m['away']['score']} {$m['away']['name']}\n";
}
```

That runs on the free key.

## Contents

- [What the data covers](#what-the-data-covers)
- [Install](#install)
- [Quick start](#quick-start)
- [What the free key opens](#what-the-free-key-opens)
- [Recipes](#recipes): [find a team](#find-a-team) · [league table](#a-league-table) · [lineups and timeline](#lineups-and-the-scoring-timeline) · [form and head to head](#form-and-head-to-head) · [player career](#a-players-career) · [top scorers](#top-scorers-of-a-season) · [beyond the score](#beyond-the-score) · [analytics](#analytics) · [Test ratings](#test-ratings) · [on a web page](#on-a-web-page)
- [Every endpoint](#every-endpoint)
- [Paging](#paging)
- [Errors](#errors)
- [Limits and retries](#limits-and-retries)
- [Settings](#settings)
- [Questions](#questions)

## What the data covers

| | |
|---|---|
| **Union** | Every Test since 1871, and the Six Nations, World Cup, Rugby Championship, Champions Cup, Premiership, Top 14, United Rugby Championship, Super Rugby and more |
| **Sevens and league** | SVNS for men and women, the NRL since 1908 and Super League since 1996 |
| **Women's rugby** | The World Cup, Six Nations, Premiership Women's Rugby, WXV and more |
| **Matches** | Scores, half time, venue, referee, both matchday squads, and every try, kick and card to the minute |
| **Tables** | Standings by season, with bonus points |
| **Teams** | Squads, form, results, fixtures and head to head |
| **Players** | Profiles, seasons, career totals and latest matches |
| **Analytics** | Fourteen analyses, from home advantage and bench impact to referees, weather and rest days |

Older and lower-level matches have fewer details than recent ones. The [coverage page](https://rugbyapi.com/documentation/coverage) says how much is held for each competition.

## Install

```bash
composer require rugbyapi/php-sdk
```

PHP 8.1 or newer with curl, which almost every host has. It uses nothing else.

Without Composer, copy the `src` folder to your site and `require 'src/autoload.php';`.

## Quick start

1. Get a [free key](https://rugbyapi.com/documentation/free-key). No card is needed.
2. Set it as `RUGBY_API_KEY`, or pass it to `new Client('your key')`. Keep it on your server, out of the page and out of your repository.
3. Ask for something:

```php
use RugbyApi\Client;

$rugby = new Client();
foreach ($rugby->matches->fixtures(14) as $m) {
    echo "{$m['date']} {$m['competition']['name']}: {$m['home']['name']} v {$m['away']['name']}\n";
}
```

An answer reads like an array, and holds what the API said about the call:

```php
$team = $rugby->teams->get('tm_2SF953S');
$team['name'];                            // Bristol
$team->data;                              // the whole answer as a plain array

$form = $rugby->teams->form('tm_2SF953S');
count($form);                             // 5 matches
$form->meta['form'];                      // WLWLW, and whatever else came beside the list
$rugby->limits()['remaining'];            // lookups left today
```

What a call must have goes first. Everything else is a named argument with the API's own name, such as `competition: 'cp_2HH5V21'`. Dates can be text or a `DateTime`.

There are more ready-to-run scripts in [`examples/`](examples).

## What the free key opens

13 of the 46 endpoints here, marked **Free** in [the table below](#every-endpoint), with 50 lookups a day. Matches on it run from yesterday to every fixture ahead, in every competition. Current league tables, teams, Test ratings and search are open too.

A call your plan does not reach throws `UpgradeRequiredException`, which says which plan opens it.

## Recipes

### Find a team

```php
foreach ($rugby->archive->search('bristol') as $found) {
    echo $found['type'], ' ', $found['id'], ' ', $found['name'], "\n";
}
```

It finds competitions and players the same way. Ids never change, so you only look one up once.

### A league table

```php
$seasons = $rugby->competitions->seasons('cp_2HH5V21')->rows();   // the Premiership, newest first
$season = current(array_filter($seasons, fn ($s) => $s['current'])) ?: $seasons[0];   // the newest can be one that has not begun
foreach ($rugby->seasons->standings($season['id']) as $r) {
    echo "{$r['pos']} {$r['team']['name']}  won {$r['w']}, drew {$r['d']}, lost {$r['l']}, {$r['pts']} points\n";
}
```

### Lineups and the scoring timeline

```php
$match = $rugby->matches->get('mt_2J3WBQA', ['lineups', 'timeline']);
foreach ($match['lineups']['home'] as $p) {
    echo $p['shirt'], ' ', $p['player']['name'], ', ', $p['position'], $p['captain'] ? ' (captain)' : '', "\n";
}
foreach ($match['timeline'] as $e) {
    echo "{$e['minute']}' {$e['type']} ", $e['player']['name'] ?? '', " {$e['score']['home']}-{$e['score']['away']}\n";
}

$rugby->matches->timeline('mt_2J3WBQA', type: 'try');            // only the tries
```

### Form and head to head

```php
echo $rugby->teams->form('tm_2SF953S', last: 10)->meta['form'], "\n";     // WLWLW...

$meetings = $rugby->teams->headToHead('tm_2SF953S', 'tm_2GVM2JF');
$s = $meetings->meta['summary'];
echo "{$s['played']} matches, {$s['team_a_wins']} to {$s['team_b_wins']}, {$s['draws']} drawn\n";
foreach ($meetings as $m) {
    echo "{$m['date']} {$m['home']['name']} {$m['home']['score']}-{$m['away']['score']} {$m['away']['name']}\n";
}
```

### A player's career

```php
$career = $rugby->players->career('pl_0NCVEZ6');
echo "{$career->meta['totals']['apps']} appearances, {$career->meta['totals']['tries']} tries\n";

foreach ($rugby->players->seasons('pl_0NCVEZ6') as $s) {
    echo "{$s['season']['name']} {$s['competition']['name']}: {$s['apps']} appearances, {$s['tries']} tries\n";
}
```

### Top scorers of a season

```php
foreach ($rugby->stats->topScorers(season: 'ss_2430VBG') as $s) {       // or match: 'mt_...', or team: 'tm_...' as well
    echo $s['player']['name'], ', ', $s['team']['name'], ': ', $s['points'], "\n";
}
```

`tryScorers()` and `discipline()` work the same way, and all three also take a `competition` with `season_from` and `season_to`. A season's leaders are the top 25. For more, ask with `page: 1` and go through `items()`.

### Beyond the score

```php
$stats = $rugby->matches->stats('mt_2J3WBQA');                   // possession, tackles, carries, scrums and more
echo "{$stats['home']['team']['name']}: {$stats['home']['possession_pct']}% of the ball, {$stats['home']['tackles']} tackles\n";

foreach ($rugby->stats->appearances(team: 'tm_2SF953S')->items(10) as $s) {
    echo "{$s['player']['name']}, {$s['apps']} matches since {$s['first_match_date']}\n";
}
```

### Analytics

```php
$home = $rugby->analytics->homeAdvantage(competition: 'cp_2HH5V21');
echo "Home sides win {$home['home_win_pct']}%, by {$home['avg_home_margin']} points on average\n";
echo $home->meta['basis']['matches_counted'], " matches counted\n";

foreach ($rugby->analytics->bench(season: 'ss_3ZYFH1P')['teams'] as $t) {
    echo $t['team']['name'], ' ', $t['replacement_points_per_match'], "\n";
}
```

Each one takes a team, a competition or a season. `meta['notes']` says in plain words how the figures are worked out.

### Test ratings

```php
foreach (array_slice($rugby->teams->rankings()->rows(), 0, 10) as $r) {
    echo "{$r['rank']} {$r['team']['name']} {$r['rating']}\n";
}

$rugby->teams->rankings('1999-11-06');                           // as they stood after the 1999 World Cup final
```

These are the Rugby API's own ratings of the men's national sides, worked out from every Test since 1871.

### On a web page

Ask once, keep the answer for a while, and show every visitor the same copy. Your key stays on the server, and a page with many visitors costs one lookup an hour:

```php
$file = __DIR__ . '/table.json';
if (!is_file($file) || filemtime($file) < time() - 3600) {
    $seasons = $rugby->competitions->seasons('cp_2HH5V21')->rows();
    $season = current(array_filter($seasons, fn ($s) => $s['current'])) ?: $seasons[0];
    file_put_contents($file, json_encode($rugby->seasons->standings($season['id'])), LOCK_EX);
}

echo "<table>\n";
foreach (json_decode(file_get_contents($file), true) as $r) {
    echo '<tr><td>', $r['pos'], '</td><td>', htmlspecialchars($r['team']['name']), '</td><td>', $r['pts'], "</td></tr>\n";
}
echo "</table>\n";
```

The free key opens league tables and fixtures, so a club site can run on it.

## Every endpoint

Each endpoint links to its own page in the documentation, with every parameter. **Live** also opens everything marked **Archive**.

### Matches

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `matches->list()` | [`GET /v1/matches`](https://rugbyapi.com/documentation/matches/list) | Every match in a range of dates, newest first, 50 a page | Free |
| `matches->get()` | [`GET /v1/matches/{id}`](https://rugbyapi.com/documentation/matches/get) | One match in full, with venue, referee, half time and how complete it is | Free |
| `matches->lineups()` | [`GET /v1/matches/{id}/lineups`](https://rugbyapi.com/documentation/matches/lineups) | Both matchday squads, with shirt, role, position and captain | Archive |
| `matches->timeline()` | [`GET /v1/matches/{id}/timeline`](https://rugbyapi.com/documentation/matches/timeline) | Every try, kick and card to the minute, with the player and the score after it | Archive |
| `matches->stats()` | [`GET /v1/matches/{id}/stats`](https://rugbyapi.com/documentation/matches/stats) | Possession, territory, tackles, carries, scrums and line-outs, for each side and player | Archive |
| `matches->fixtures()` | [`GET /v1/fixtures`](https://rugbyapi.com/documentation/matches/fixtures) | Matches still to be played, nearest first | Free |
| `matches->results()` | [`GET /v1/results`](https://rugbyapi.com/documentation/matches/results) | Finished matches since a date, newest first | Free |
| `matches->today()` | [`GET /v1/matches/today`](https://rugbyapi.com/documentation/matches/today) | Today's matches in a time zone such as `Europe/London`, with the kickoff in local time | Live |
| `matches->live()` | [`GET /v1/matches/live`](https://rugbyapi.com/documentation/matches/live) | Matches being played now, with the score, the clock and every try, kick and card so far | Live |

### Competitions

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `competitions->list()` | [`GET /v1/competitions`](https://rugbyapi.com/documentation/competitions/list) | Every competition, with its seasons and how deep the data goes | Free |
| `competitions->seasons()` | [`GET /v1/competitions/{id}/seasons`](https://rugbyapi.com/documentation/competitions/seasons) | Every season of a competition, newest first | Free |

### Seasons

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `seasons->standings()` | [`GET /v1/seasons/{id}/standings`](https://rugbyapi.com/documentation/competitions/standings) | The league table, with bonus points | Free |
| `seasons->matches()` | [`GET /v1/seasons/{id}/matches`](https://rugbyapi.com/documentation/competitions/season-matches) | Every fixture and result of a season, oldest first, 50 a page | Archive |
| `seasons->rounds()` | [`GET /v1/seasons/{id}/rounds`](https://rugbyapi.com/documentation/competitions/rounds) | A season's rounds in order, with the one being played now, and its pools | Free |
| `seasons->players()` | [`GET /v1/seasons/{id}/players`](https://rugbyapi.com/documentation/competitions/season-players) | Every player's figures for one season, not only the leaders | Archive |

### Teams

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `teams->get()` | [`GET /v1/teams/{id}`](https://rugbyapi.com/documentation/teams/get) | A team, with the competitions it has played in over the last year | Free |
| `teams->squad()` | [`GET /v1/teams/{id}/squad`](https://rugbyapi.com/documentation/teams/squad) | Every player a team lists now, with position and nationality | Archive |
| `teams->form()` | [`GET /v1/teams/{id}/form`](https://rugbyapi.com/documentation/teams/form) | A team's last results, 1 to 20 of them, and the run as one string in `meta['form']` | Archive |
| `teams->matches()` | [`GET /v1/teams/{id}/matches`](https://rugbyapi.com/documentation/teams/matches) | A team's results and fixtures, newest first, up to 200 | Archive |
| `teams->headToHead()` | [`GET /v1/head-to-head`](https://rugbyapi.com/documentation/teams/head-to-head) | Every meeting of two teams, newest first, with the record in `meta['summary']` | Archive |
| `teams->rankings()` | [`GET /v1/rankings`](https://rugbyapi.com/documentation/teams/rankings) | The API's own ratings of the men's national sides, from every Test since 1871, now or on a date | Free |

### Players

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `players->get()` | [`GET /v1/players/{id}`](https://rugbyapi.com/documentation/players/get) | A player's profile, with position, team, height and weight where known | Archive |
| `players->seasons()` | [`GET /v1/players/{id}/seasons`](https://rugbyapi.com/documentation/players/seasons) | Appearances, starts, tries, kicks, cards and points by season | Archive |
| `players->career()` | [`GET /v1/players/{id}/career`](https://rugbyapi.com/documentation/players/career) | Totals for each competition, and for the whole career in `meta['totals']` | Archive |
| `players->matches()` | [`GET /v1/players/{id}/matches`](https://rugbyapi.com/documentation/players/matches) | The last 50 matches a player was named in, with shirt, role and points | Archive |

### Leaders

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `stats->topScorers()` | [`GET /v1/stats/top-scorers`](https://rugbyapi.com/documentation/stats/top-scorers) | Most points, with how they were scored | Archive |
| `stats->tryScorers()` | [`GET /v1/stats/try-scorers`](https://rugbyapi.com/documentation/stats/try-scorers) | Most tries | Archive |
| `stats->discipline()` | [`GET /v1/stats/discipline`](https://rugbyapi.com/documentation/stats/discipline) | Yellow and red cards by player | Archive |
| `stats->appearances()` | [`GET /v1/stats/appearances`](https://rugbyapi.com/documentation/stats/appearances) | The players named in the most matches for a team or a competition | Archive |

### Analytics

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `analytics->scoringBands()` | [`GET /v1/analytics/scoring-bands`](https://rugbyapi.com/documentation/analytics/scoring-bands) | When points are scored and conceded, in ten-minute bands | Live |
| `analytics->gameState()` | [`GET /v1/analytics/game-state`](https://rugbyapi.com/documentation/analytics/game-state) | Half-time leads, comebacks, lead changes and close games | Live |
| `analytics->bonusPoints()` | [`GET /v1/analytics/bonus-points`](https://rugbyapi.com/documentation/analytics/bonus-points) | How often sides earn the try bonus and the losing bonus | Live |
| `analytics->discipline()` | [`GET /v1/analytics/discipline`](https://rugbyapi.com/documentation/analytics/discipline) | Cards, and the points they cost while a player is off | Live |
| `analytics->goalKicking()` | [`GET /v1/analytics/goal-kicking`](https://rugbyapi.com/documentation/analytics/goal-kicking) | Conversions landed out of tries scored, by team and by kicker | Live |
| `analytics->bench()` | [`GET /v1/analytics/bench`](https://rugbyapi.com/documentation/analytics/bench) | What replacements add in points, tries and cards | Live |
| `analytics->rotation()` | [`GET /v1/analytics/rotation`](https://rugbyapi.com/documentation/analytics/rotation) | Players used, changes to the starting side and usual pairings | Live |
| `analytics->homeAdvantage()` | [`GET /v1/analytics/home-advantage`](https://rugbyapi.com/documentation/analytics/home-advantage) | Home and away win rates and margins | Live |
| `analytics->totals()` | [`GET /v1/analytics/totals`](https://rugbyapi.com/documentation/analytics/totals) | Total points and winning margins: averages and how they spread | Live |
| `analytics->referees()` | [`GET /v1/analytics/referees`](https://rugbyapi.com/documentation/analytics/referees) | Each referee beside the average, for points, cards and close games | Live |
| `analytics->weather()` | [`GET /v1/analytics/weather`](https://rugbyapi.com/documentation/analytics/weather) | Results by rain, wind and temperature at kickoff | Live |
| `analytics->restTravel()` | [`GET /v1/analytics/rest-travel`](https://rugbyapi.com/documentation/analytics/rest-travel) | Days of rest and distance from home, beside results | Live |
| `analytics->firstTry()` | [`GET /v1/analytics/first-try`](https://rugbyapi.com/documentation/analytics/first-try) | Who scores the first try and when, and how often that side wins | Live |
| `analytics->crowds()` | [`GET /v1/analytics/crowds`](https://rugbyapi.com/documentation/analytics/crowds) | Attendance by team, ground and season | Live |

### Search and status

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `archive->search()` | [`GET /v1/search`](https://rugbyapi.com/documentation/platform/search) | Competitions, teams and players by at least 2 letters of a name, with their ids | Free |
| `archive->status()` | [`GET /v1/status`](https://rugbyapi.com/documentation/platform/status) | When the archive was last updated, and its newest result | Free |

### Your key

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `account->usage()` | [`GET /v1/usage`](https://rugbyapi.com/documentation/platform/usage) | The plan, lookups used today and what is left | Free |

## Paging

Matches by date, and the matches and players of a season, come 50 at a time. `foreach` on an answer goes through its own page, and `items()` through every page, each asked for as it is reached:

```php
$season = $rugby->seasons->matches('ss_2430VBG');
foreach ($season as $m) { }                  // this page, 50 matches
foreach ($season->items(60) as $m) { }       // the first 60
foreach ($season->items() as $m) { }         // every match
$second = $season->next();                   // or one page at a time, null after the last
```

Each page is one lookup. The other lists come whole.

## Errors

Every exception extends `ClientException`. Those the API sends are an `ApiException`, with `status`, `errorCode`, and in `error` everything the API said. The code never changes, so it is safe to test for.

| Exception | When |
|---|---|
| `AuthenticationException` | No key, one the API does not know, or one that was replaced |
| `UpgradeRequiredException` | The endpoint or the dates are on a bigger plan, which `planNeeded()` names |
| `NotFoundException` | Nothing has that id |
| `ValidationException` | A parameter is missing, malformed or unknown; the message names it |
| `RateLimitException` | Today's lookups are used; `$e->error['resets_utc']` says when they start again |
| `ServerException` | Something went wrong on the API's side |
| `ConnectionException` | No answer came back |

```php
use RugbyApi\Exception\{ClientException, NotFoundException, UpgradeRequiredException};

try {
    $match = $rugby->matches->get('mt_2J3WBQA');
} catch (NotFoundException) {
    $match = null;
} catch (UpgradeRequiredException $e) {
    echo $e->getMessage(), ' ', $e->planNeeded(), "\n";
} catch (ClientException $e) {
    error_log($e->getMessage());             // anything else, a lost connection included
}
```

The API's own list is on the [errors page](https://rugbyapi.com/documentation/guides/errors).

## Limits and retries

- Plans have a number of lookups a day, starting again at 00:00 UTC.
- Only an answer with data counts. A mistyped id, a refused call and `$rugby->account->usage()` cost nothing.
- Server errors and lost connections are tried twice more, with a growing wait. Everything else is thrown at once.
- `$rugby->limits()` holds the limits from the last answer.

More is on the [rate limits page](https://rugbyapi.com/documentation/guides/rate-limits).

## Settings

```php
$rugby = new Client(
    'your key',
    timeout: 30,          // seconds for one call
    maxRetries: 2,
    maxRetryDelay: 60,    // a longer wait is an exception instead
);
```

`transport` sends the calls by other means, such as your framework's own HTTP client or a test.

Any path can also be asked for directly: `$rugby->get('/v1/teams/{id}/squad', ['id' => 'tm_2SF953S'])`.

## Questions

**Is there a free rugby API?** Yes. A [free key](https://rugbyapi.com/documentation/free-key) reads yesterday's results, today's matches, every fixture ahead, current league tables, teams and Test ratings, with no card.

**Does it have live rugby scores?** Yes, on the Live plan. `$rugby->matches->live()` gives the score, the clock and every try, kick and card so far.

**Does it cover rugby league and sevens?** Yes. The NRL, Super League and SVNS are all here, and `$rugby->archive->search('nrl')` finds their ids. The scoring detail is deepest in union.

**Does it have the Six Nations and the World Cup?** Yes, both for men and women, with lineups and scoring timelines for most matches.

**How far back do results go?** To the first Test in 1871. Lineups and timelines are mostly on recent seasons.

**Does it work in WordPress and Laravel?** Yes. It is plain PHP with no other packages, so it fits any site. Keep the answers for a while, as [on a web page](#on-a-web-page) shows.

**Is there a version for another language?** Yes: [Python](https://github.com/RugbyAPI/python-sdk) and [R](https://github.com/RugbyAPI/r-sdk).

**Can an AI assistant use it?** Yes. The API has its own [MCP server](https://rugbyapi.com/documentation/mcp) for Claude and other assistants.

**Something is wrong or missing.** For the data or your account, use the [support page](https://rugbyapi.com/support). For this client, open an [issue](https://github.com/RugbyAPI/php-sdk/issues).

## Licence

The code is MIT licensed, see [LICENSE](LICENSE). The data is under the [API's terms](https://rugbyapi.com/terms).
