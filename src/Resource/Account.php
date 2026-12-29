<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** Your key. */
final class Account
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The plan, lookups used today and what is left. It does not count as one. Open to the free key.
     *
     * GET /v1/usage
     */
    public function usage(): Response
    {
        return $this->client->get('/v1/usage');
    }
}
