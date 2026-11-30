<?php

namespace ErnestDefoe\Answers\Event;

use Flarum\Discussion\Discussion;
use Flarum\User\User;

/** Public: other extensions (Kudos, Cadence, Buzz, Vantage…) listen for it. */
class QuestionClosedAsDuplicate
{
    public function __construct(public Discussion $discussion, public Discussion $original, public User $actor)
    {
    }
}
