<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** The archive as a whole: finding things in it, and how fresh it is. */
final class Archive
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Competitions, teams and players by at least 2 letters of a name, with their ids. Open to the free key.
     *
     * GET /v1/search
     *
     * @param string $q at least 2 letters of a name
     */
    public function search(string $q): Response
    {
        return $this->client->get('/v1/search', ['q' => $q]);
    }

    /**
     * When the archive was last updated, and its newest result. Open to the free key.
     *
     * GET /v1/status
     */
    public function status(): Response
    {
        return $this->client->get('/v1/status');
    }
}
