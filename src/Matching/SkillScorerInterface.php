<?php

namespace App\Matching;

use App\Entity\Application;
use App\Entity\JobOffer;
use App\Entity\User;

/**
 * CONTRACT: Each skill scorer receives a candidate and a job offer,
 * and returns a score between 0 and 100 for its specific skill category.
 *
 * CERTIFICATION TOPIC: This is the interface that tagged services implement.
 * Tag: app.skill_scorer
 */
interface SkillScorerInterface
{
    /**
     * Returns a score 0–100 for this scorer's skill category.
     */
    public function score(User $candidate, JobOffer $jobOffer): int;

    /**
     * Human-readable name for this scorer (used in debug output).
     */
    public function getName(): string;
}
