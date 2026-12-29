<?php

declare(strict_types=1);

namespace RugbyApi\Exception;

/** The call, or the date asked for, is on a bigger plan. */
class UpgradeRequiredException extends ApiException
{
    /** The plan that opens it, as the API names it. */
    public function planNeeded(): ?string
    {
        $plan = $this->error['plan'] ?? null;
        return $plan === null ? null : implode(', ', (array) $plan);
    }
}
