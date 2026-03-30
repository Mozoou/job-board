<?php

namespace App\Service\Matching\Scorer;

use App\Entity\JobOffer;
use App\Entity\User;
use App\Service\Matching\SkillScorerInterface;

/**
 * Scores location compatibility between candidate and job offer.
 *
 * TODO: Add a $location field to the User entity and compare it
 * against $jobOffer->getLocation(). For now returns a fixed score
 * so the MatchingService has two scorers to average.
 */
class LocationScorer implements SkillScorerInterface
{
    public function score(User $candidate, JobOffer $jobOffer): int
    {
        // TODO: implement real location matching
        // e.g. if $candidate->getLocation() === $jobOffer->getLocation() → 100
        // or if job is 'remote' → 100
        // or use a distance API
        return 70;
    }

    public function getName(): string
    {
        return 'location';
    }
}
