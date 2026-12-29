<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** Teams: squads, form, matches, head to head and the ratings of the national sides. */
final class Teams
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * A team, with the competitions it has played in over the last year. Open to the free key.
     *
     * GET /v1/teams/{id}
     *
     * @param string $team_id a team id, such as tm_2SF953S
     */
    public function get(string $team_id): Response
    {
        return $this->client->get('/v1/teams/{id}', ['id' => $team_id]);
    }

    /**
     * Every player a team lists now, with position and nationality. Needs the Archive plan.
     *
     * GET /v1/teams/{id}/squad
     *
     * @param string $team_id a team id, such as tm_2SF953S
     */
    public function squad(string $team_id): Response
    {
        return $this->client->get('/v1/teams/{id}/squad', ['id' => $team_id]);
    }

    /**
     * A team's last results, 1 to 20 of them, and the run as one string in `meta['form']`. Needs the Archive plan.
     *
     * GET /v1/teams/{id}/form
     *
     * @param string $team_id a team id, such as tm_2SF953S
     * @param int|null $last how many matches, 1 to 20
     */
    public function form(string $team_id, ?int $last = null): Response
    {
        return $this->client->get('/v1/teams/{id}/form', ['id' => $team_id, 'last' => $last]);
    }

    /**
     * A team's results and fixtures, newest first, up to 200. Needs the Archive plan.
     *
     * GET /v1/teams/{id}/matches
     *
     * @param string $team_id a team id, such as tm_2SF953S
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function matches(string $team_id, ?string $season = null): Response
    {
        return $this->client->get('/v1/teams/{id}/matches', ['id' => $team_id, 'season' => $season]);
    }

    /**
     * Every meeting of two teams, newest first, with the record in `meta['summary']`. Needs the Archive plan.
     *
     * GET /v1/head-to-head
     *
     * @param string $team_a a team id, such as tm_2SF953S
     * @param string $team_b the other team's id
     */
    public function headToHead(string $team_a, string $team_b): Response
    {
        return $this->client->get('/v1/head-to-head', ['team_a' => $team_a, 'team_b' => $team_b]);
    }

    /**
     * The API's own ratings of the men's national sides, from every Test since 1871, now or on a date. Open to the
     * free key.
     *
     * GET /v1/rankings
     *
     * @param string|\DateTimeInterface|null $as_of the ratings as they stood on this day, as YYYY-MM-DD or a date object
     */
    public function rankings(string|\DateTimeInterface|null $as_of = null): Response
    {
        return $this->client->get('/v1/rankings', ['as_of' => $as_of]);
    }
}
