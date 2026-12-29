<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** One season: its table and its matches. */
final class Seasons
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The league table, with bonus points. A free key reads the current season. Open to the free key.
     *
     * GET /v1/seasons/{id}/standings
     *
     * @param string $season_id a season id, such as ss_2430VBG
     */
    public function standings(string $season_id): Response
    {
        return $this->client->get('/v1/seasons/{id}/standings', ['id' => $season_id]);
    }

    /**
     * Every fixture and result of a season, oldest first, 50 a page. `stage` is `league`, `pool`, `playoff` or
     * `knockout`. Needs the Archive plan.
     *
     * GET /v1/seasons/{id}/matches
     *
     * @param string $season_id a season id, such as ss_2430VBG
     * @param string|null $round a round, such as 2
     * @param string|null $stage league, pool, playoff or knockout
     * @param int|null $pool the number of a pool
     * @param string|list<string>|null $include more to add to each match, one or several as ['venue', 'half_time']
     * @param int|null $page which page
     */
    public function matches(
        string $season_id,
        ?string $round = null,
        ?string $stage = null,
        ?int $pool = null,
        string|array|null $include = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/seasons/{id}/matches', [
            'id' => $season_id,
            'round' => $round,
            'stage' => $stage,
            'pool' => $pool,
            'include' => $include,
            'page' => $page,
        ]);
    }

    /**
     * A season's rounds in order, with the one being played now, and its pools. Open to the free key.
     *
     * GET /v1/seasons/{id}/rounds
     *
     * @param string $season_id a season id, such as ss_2430VBG
     */
    public function rounds(string $season_id): Response
    {
        return $this->client->get('/v1/seasons/{id}/rounds', ['id' => $season_id]);
    }

    /**
     * Every player's appearances, tries, kicks, cards and points in a season, 50 a page. `sort` is `apps`, `starts`,
     * `points`, `tries` or `cards`. Needs the Archive plan.
     *
     * GET /v1/seasons/{id}/players
     *
     * @param string $season_id a season id, such as ss_2430VBG
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $position keep to one position
     * @param int|null $min_apps appearances a player needs to be listed
     * @param string|null $sort apps, starts, points, tries or cards
     * @param int|null $page which page
     */
    public function players(
        string $season_id,
        ?string $team = null,
        ?string $position = null,
        ?int $min_apps = null,
        ?string $sort = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/seasons/{id}/players', [
            'id' => $season_id,
            'team' => $team,
            'position' => $position,
            'min_apps' => $min_apps,
            'sort' => $sort,
            'page' => $page,
        ]);
    }
}
