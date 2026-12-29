<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** Players: profiles, seasons, careers and matches. */
final class Players
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * A player's profile, with position, team, height and weight where known. Needs the Archive plan.
     *
     * GET /v1/players/{id}
     *
     * @param string $player_id a player id, such as pl_0NCVEZ6
     */
    public function get(string $player_id): Response
    {
        return $this->client->get('/v1/players/{id}', ['id' => $player_id]);
    }

    /**
     * Appearances, starts, tries, kicks, cards and points by season. Needs the Archive plan.
     *
     * GET /v1/players/{id}/seasons
     *
     * @param string $player_id a player id, such as pl_0NCVEZ6
     */
    public function seasons(string $player_id): Response
    {
        return $this->client->get('/v1/players/{id}/seasons', ['id' => $player_id]);
    }

    /**
     * Totals for each competition, and for the whole career in `meta['totals']`. Needs the Archive plan.
     *
     * GET /v1/players/{id}/career
     *
     * @param string $player_id a player id, such as pl_0NCVEZ6
     */
    public function career(string $player_id): Response
    {
        return $this->client->get('/v1/players/{id}/career', ['id' => $player_id]);
    }

    /**
     * The last 50 matches a player was named in, with shirt, role and points. `meta['total']` has the number of all of
     * them. Needs the Archive plan.
     *
     * GET /v1/players/{id}/matches
     *
     * @param string $player_id a player id, such as pl_0NCVEZ6
     */
    public function matches(string $player_id): Response
    {
        return $this->client->get('/v1/players/{id}/matches', ['id' => $player_id]);
    }
}
