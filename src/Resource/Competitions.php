<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** Competitions, and the seasons held for each. */
final class Competitions
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Every competition, with its seasons and how deep the data goes. `code` is `union`, `sevens` or `league`. Open to
     * the free key.
     *
     * GET /v1/competitions
     *
     * @param string|null $region keep to one part of the world
     * @param string|null $code union, sevens or league
     */
    public function list(?string $region = null, ?string $code = null): Response
    {
        return $this->client->get('/v1/competitions', ['region' => $region, 'code' => $code]);
    }

    /**
     * Every season of a competition, newest first. Open to the free key.
     *
     * GET /v1/competitions/{id}/seasons
     *
     * @param string $competition_id a competition id, such as cp_2HH5V21
     */
    public function seasons(string $competition_id): Response
    {
        return $this->client->get('/v1/competitions/{id}/seasons', ['id' => $competition_id]);
    }
}
