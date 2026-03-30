<?php

namespace App\Service\Matching\Scorer;

use App\Entity\JobOffer;
use App\Entity\User;
use App\Service\Matching\SkillScorerInterface;

/**
 * Scores how well a candidate's technical skills match the job's required skills.
 *
 * CERTIFICATION TOPIC: This is a tagged service.
 * The tag 'app.skill_scorer' is applied automatically in services.yaml
 * because it implements SkillScorerInterface.
 *
 * NOTE: In a real app, the candidate would have a skills[] field on their profile.
 * For now we use a simple simulation — YOU will add the real skills field
 * to the User entity as your first coding task.
 */
class TechnicalSkillScorer implements SkillScorerInterface
{
    public function score(User $candidate, JobOffer $jobOffer): int
    {
        // TODO: Replace this with real candidate skills from User entity.
        // For now, simulate a score based on the number of required skills.
        // When you add a $skills array to User, implement the real intersection logic:
        //
        //   $required  = $jobOffer->getRequiredSkills();
        //   $candidate = $candidate->getSkills();
        //   $matched   = array_intersect($required, $candidate);
        //   return empty($required) ? 100 : (int) round(count($matched) / count($required) * 100);

        $required = $jobOffer->getRequiredSkills();
        return empty($required) ? 50 : min(100, count($required) * 15);
    }

    public function getName(): string
    {
        return 'technical_skills';
    }
}
