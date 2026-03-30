<?php

namespace App\Exception;

/**
 * CERTIFICATION TOPIC: Custom domain exceptions.
 *
 * Thrown when a candidate tries to apply to a job they already applied to.
 * You can catch this in a KernelEvents::EXCEPTION listener to return
 * a clean JSON error response instead of a 500.
 */
class DuplicateApplicationException extends \DomainException
{
    public function __construct(int $jobOfferId)
    {
        parent::__construct("You have already applied to job offer #{$jobOfferId}.");
    }
}
