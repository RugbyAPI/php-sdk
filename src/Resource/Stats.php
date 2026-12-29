<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** The leaders of a season, a match, or a competition over the years. `season_from` and `season_to` are years, and a team narrows any of them. */
final class Stats
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Most points, with how they were scored. Needs the Archive plan.
     *
     * GET /v1/stats/top-scorers
     *
     * @param string|null $season a season id, such as ss_2430VBG
     * @param string|null $match a match id, such as mt_2J3WBQA
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param int|null $season_from the first season, by the year it begins
     * @param int|null $season_to the last season, by the year it begins
     * @param int|null $page which page
     */
    public function topScorers(
        ?string $season = null,
        ?string $match = null,
        ?string $team = null,
        ?string $competition = null,
        ?int $season_from = null,
        ?int $season_to = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/stats/top-scorers', [
            'season' => $season,
            'match' => $match,
            'team' => $team,
            'competition' => $competition,
            'season_from' => $season_from,
            'season_to' => $season_to,
            'page' => $page,
        ]);
    }

    /**
     * Most tries. Needs the Archive plan.
     *
     * GET /v1/stats/try-scorers
     *
     * @param string|null $season a season id, such as ss_2430VBG
     * @param string|null $match a match id, such as mt_2J3WBQA
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param int|null $season_from the first season, by the year it begins
     * @param int|null $season_to the last season, by the year it begins
     * @param int|null $page which page
     */
    public function tryScorers(
        ?string $season = null,
        ?string $match = null,
        ?string $team = null,
        ?string $competition = null,
        ?int $season_from = null,
        ?int $season_to = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/stats/try-scorers', [
            'season' => $season,
            'match' => $match,
            'team' => $team,
            'competition' => $competition,
            'season_from' => $season_from,
            'season_to' => $season_to,
            'page' => $page,
        ]);
    }

    /**
     * Yellow and red cards by player. Needs the Archive plan.
     *
     * GET /v1/stats/discipline
     *
     * @param string|null $season a season id, such as ss_2430VBG
     * @param string|null $match a match id, such as mt_2J3WBQA
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param int|null $season_from the first season, by the year it begins
     * @param int|null $season_to the last season, by the year it begins
     * @param int|null $page which page
     */
    public function discipline(
        ?string $season = null,
        ?string $match = null,
        ?string $team = null,
        ?string $competition = null,
        ?int $season_from = null,
        ?int $season_to = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/stats/discipline', [
            'season' => $season,
            'match' => $match,
            'team' => $team,
            'competition' => $competition,
            'season_from' => $season_from,
            'season_to' => $season_to,
            'page' => $page,
        ]);
    }

    /**
     * The players named in the most matches for a team or a competition, with the first and last of them, 50 a page.
     * Needs the Archive plan.
     *
     * GET /v1/stats/appearances
     *
     * @param string|null $season a season id, such as ss_2430VBG
     * @param string|null $match a match id, such as mt_2J3WBQA
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param int|null $season_from the first season, by the year it begins
     * @param int|null $season_to the last season, by the year it begins
     * @param int|null $page which page
     */
    public function appearances(
        ?string $season = null,
        ?string $match = null,
        ?string $team = null,
        ?string $competition = null,
        ?int $season_from = null,
        ?int $season_to = null,
        ?int $page = null,
    ): Response {
        return $this->client->get('/v1/stats/appearances', [
            'season' => $season,
            'match' => $match,
            'team' => $team,
            'competition' => $competition,
            'season_from' => $season_from,
            'season_to' => $season_to,
            'page' => $page,
        ]);
    }
}
