<?php

namespace ErnestDefoe\Answers\Event;

/** Public: other extensions (Kudos, Cadence, Buzz, Vantage…) listen for it. */
class ReputationChanged
{
    public function __construct(public int $userId, public int $tagId, public int $points, public string $reason)
    {
    }
}
