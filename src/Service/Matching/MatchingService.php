<?php

namespace App\Service\Matching;

use App\Entity\Application;
use App\Entity\JobOffer;
use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

/**
 * CERTIFICATION TOPIC: Service that collects all SkillScorerInterface
 * implementations via #[TaggedIterator].
 *
 * Each scorer is a separate service tagged with 'app.skill_scorer'.
 * This service averages their scores to produce a final matching score.
 *
 * HOW IT WORKS:
 * 1. services.yaml tags every SkillScorerInterface implementation automatically
 * 2. #[TaggedIterator] injects them all here as an iterable
 * 3. The score() method runs each scorer and averages the results
 *
 * TO LEARN: Read https://symfony.com/doc/current/service_container/tags.html
 */
class MatchingService
{
    /**
     * @param iterable<SkillScorerInterface> $scorers Injected by #[TaggedIterator]
     */
    public function __construct(
        #[AutowireIterator('app.skill_scorer')]
        private readonly iterable $scorers,
    ) {}

    /**
     * Compute a matching score (0–100) between a candidate and a job offer.
     * Stores the result on the Application entity.
     */
    public function computeScore(User $candidate, JobOffer $jobOffer): int
    {
        $scores = [];

        foreach ($this->scorers as $scorer) {
            $scores[$scorer->getName()] = $scorer->score($candidate, $jobOffer);
        }

        if (empty($scores)) {
            return 0;
        }

        return (int) round(array_sum($scores) / count($scores));
    }

    /**
     * Compute and apply the score directly onto an Application entity.
     */
    public function applyScore(Application $application): void
    {
        $score = $this->computeScore(
            $application->getCandidate(),
            $application->getJobOffer()
        );

        $application->setMatchingScore($score);
    }

    /**
     * Returns a breakdown of scores per scorer — useful for debugging.
     */
    public function getScoreBreakdown(User $candidate, JobOffer $jobOffer): array
    {
        $breakdown = [];

        foreach ($this->scorers as $scorer) {
            $breakdown[$scorer->getName()] = $scorer->score($candidate, $jobOffer);
        }

        return $breakdown;
    }
}
