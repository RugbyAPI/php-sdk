<?php

declare(strict_types=1);

namespace RugbyApi\Exception;

/** Something went wrong on the API's side. Tried again before it is thrown. */
class ServerException extends ApiException
{
}
