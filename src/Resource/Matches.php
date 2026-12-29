<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** Results, fixtures, lineups and scoring timelines. */
final class Matches
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Every match in a range of dates, newest first, 50 a page. The range starts yesterday and runs seven days when
     * left out, and can be up to 366 days. `status` is `scheduled`, `finished`, `postponed` or `cancelled`. `include`
     * adds `venue`, `half_time`, `context` or `quality` to every match. Open to the free key.
     *
     * GET /v1/matches
     *
     * @param string|\DateTimeInterface|null $date_from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $date_to the last day, as YYYY-MM-DD or a date object
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $status scheduled, finished, postponed or cancelled
     * @param string|list<string>|null $include more to add to each match, one or several as ['venue', 'half_time']
     * @param int|null $page which page
     */
    public function list(
        string|\DateTimeInterface|null $date_from = null,
        string|\DateTimeInterface|null $date_to = null,
        ?string $competition = null,
        ?string $team = null,
        ?string $status = null,
        string|array|null $include = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/matches', [
            'date_from' => $date_from,
            'date_to' => $date_to,
            'competition' => $competition,
            'team' => $team,
            'status' => $status,
            'include' => $include,
            'page' => $page,
        ]);
    }

    /**
     * One match in full, with venue, referee, half time and how complete it is. `include` adds `lineups`, `timeline`
     * or both, on the Archive plan. Open to the free key.
     *
     * GET /v1/matches/{id}
     *
     * @param string $match_id a match id, such as mt_2J3WBQA
     * @param string|list<string>|null $include more to add to each match, one or several as ['venue', 'half_time']
     */
    public function get(string $match_id, string|array|null $include = null): Response
    {
        return $this->client->get('/v1/matches/{id}', ['id' => $match_id, 'include' => $include]);
    }

    /**
     * Both matchday squads, with shirt, role, position and captain. Needs the Archive plan.
     *
     * GET /v1/matches/{id}/lineups
     *
     * @param string $match_id a match id, such as mt_2J3WBQA
     */
    public function lineups(string $match_id): Response
    {
        return $this->client->get('/v1/matches/{id}/lineups', ['id' => $match_id]);
    }

    /**
     * Every try, kick and card to the minute, with the player and the score after it. `type` is `try`, `penalty_try`,
     * `conversion`, `penalty_goal`, `drop_goal`, `yellow_card` or `red_card`. Needs the Archive plan.
     *
     * GET /v1/matches/{id}/timeline
     *
     * @param string $match_id a match id, such as mt_2J3WBQA
     * @param string|null $type only this kind of event, such as try
     */
    public function timeline(string $match_id, ?string $type = null): Response
    {
        return $this->client->get('/v1/matches/{id}/timeline', ['id' => $match_id, 'type' => $type]);
    }

    /**
     * Possession, territory, tackles, line breaks, carries, turnovers, scrums, line-outs and penalties for each side,
     * and the figures of each player. `side` is `home` or `away`. Needs the Archive plan.
     *
     * GET /v1/matches/{id}/stats
     *
     * @param string $match_id a match id, such as mt_2J3WBQA
     * @param string|null $side home or away
     * @param string|null $player a player id, such as pl_0NCVEZ6
     */
    public function stats(string $match_id, ?string $side = null, ?string $player = null): Response
    {
        return $this->client->get('/v1/matches/{id}/stats', [
            'id' => $match_id,
            'side' => $side,
            'player' => $player,
        ]);
    }

    /**
     * Matches still to be played, nearest first. `days` is 1 to 60, and 7 when left out. Open to the free key.
     *
     * GET /v1/fixtures
     *
     * @param int|null $days how many days ahead, 1 to 60
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|list<string>|null $include more to add to each match, one or several as ['venue', 'half_time']
     */
    public function fixtures(
        ?int $days = null,
        ?string $competition = null,
        string|array|null $include = null,
    ): Response {
        return $this->client->get('/v1/fixtures', [
            'days' => $days,
            'competition' => $competition,
            'include' => $include,
        ]);
    }

    /**
     * Finished matches since a date, newest first. Left out, the date is yesterday on a free key and seven days ago on
     * a paid plan. Open to the free key.
     *
     * GET /v1/results
     *
     * @param string|\DateTimeInterface|null $since the first day, as YYYY-MM-DD or a date object
     * @param string|null $competition a competition id, such as cp_2HH5V21
     */
    public function results(string|\DateTimeInterface|null $since = null, ?string $competition = null): Response
    {
        return $this->client->get('/v1/results', ['since' => $since, 'competition' => $competition]);
    }

    /**
     * Today's matches in a time zone such as `Europe/London`, with the kickoff in local time. Needs the Live plan.
     *
     * GET /v1/matches/today
     *
     * @param string|null $tz a time zone, such as Europe/London
     */
    public function today(?string $tz = null): Response
    {
        return $this->client->get('/v1/matches/today', ['tz' => $tz]);
    }

    /**
     * The matches being played now, with the score, the clock and every try, kick and card so far. Needs the Live
     * plan.
     *
     * GET /v1/matches/live
     *
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $match a match id, such as mt_2J3WBQA
     */
    public function live(?string $competition = null, ?string $team = null, ?string $match = null): Response
    {
        return $this->client->get('/v1/matches/live', [
            'competition' => $competition,
            'team' => $team,
            'match' => $match,
        ]);
    }
}
