<?php

declare(strict_types=1);

namespace RugbyApi\Exception;

/** Today's lookups are used. They start again at 00:00 UTC. Never tried again. */
class RateLimitException extends ApiException
{
}
