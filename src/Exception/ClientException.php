<?php

declare(strict_types=1);

namespace RugbyApi\Exception;

/** Everything this client throws of its own extends this, so one catch covers it all. */
class ClientException extends \RuntimeException
{
}
