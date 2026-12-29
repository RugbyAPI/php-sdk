<?php

declare(strict_types=1);

namespace RugbyApi\Exception;

/** The API answered with an error. The message is written for people. */
class ApiException extends ClientException
{
    /** @param array<string, mixed> $error everything the API said about it */
    final public function __construct(
        string $message,
        public readonly int $status,
        public readonly string $errorCode,
        public readonly ?string $requestId = null,
        public readonly array $error = [],
        /** Seconds until the API will answer again, where it said so. */
        public readonly ?float $retryAfter = null,
    ) {
        parent::__construct($message, $status);
    }

    /**
     * @param array<string, string> $headers
     * @param array<string, mixed>  $body
     */
    public static function from(int $status, array $headers, array $body): self
    {
        $error = is_array($body['error'] ?? null) ? $body['error'] : [];
        $code = (string) ($error['code'] ?? "http_$status");
        $class = match (true) {
            $status === 401 => AuthenticationException::class,
            in_array($status, [403], true) => UpgradeRequiredException::class,
            $status === 404, $status === 410 => NotFoundException::class,
            $status === 400, $status === 422 => ValidationException::class,
            $status === 429 => RateLimitException::class,
            $status >= 500 => ServerException::class,
            default => self::class,
        };
        $id = (string) ($error['request_id'] ?? $headers['x-request-id'] ?? '');
        $after = $headers['retry-after'] ?? null;
        return new $class((string) ($error['message'] ?? "The API answered HTTP $status."), $status, $code, $id !== '' ? $id : null, $error, is_numeric($after) ? max(0.0, (float) $after) : null);
    }
}
