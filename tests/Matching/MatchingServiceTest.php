<?php

namespace App\Tests\Matching;

use App\Entity\JobOffer;
use App\Entity\User;
use App\Matching\MatchingService;
use App\Matching\Scorer\LocationScorer;
use App\Matching\Scorer\TechnicalSkillScorer;
use PHPUnit\Framework\TestCase;

/**
 * CERTIFICATION TOPIC: Unit testing with PHPUnit.
 *
 * KernelTestCase boots the kernel (slower, has the real container).
 * TestCase doesn't boot anything (faster, pure unit test).
 *
 * For MatchingService we can use plain TestCase because it has no
 * Symfony dependencies — just pure PHP.
 */
class MatchingServiceTest extends TestCase
{
    private MatchingService $matchingService;

    protected function setUp(): void
    {
        // Inject the real scorers directly — no container needed
        $this->matchingService = new MatchingService([
            new TechnicalSkillScorer(),
            new LocationScorer(),
        ]);
    }

    public function testScoreIsComputedAndBetween0And100(): void
    {
        $candidate = new User();
        $job       = new JobOffer();
        $job->setRequiredSkills(['php', 'symfony']);

        $score = $this->matchingService->computeScore($candidate, $job);

        $this->assertGreaterThanOrEqual(0, $score);
        $this->assertLessThanOrEqual(100, $score);
    }

    public function testScoreBreakdownHasOneEntryPerScorer(): void
    {
        $candidate = new User();
        $job       = new JobOffer();
        $job->setRequiredSkills(['php']);

        $breakdown = $this->matchingService->getScoreBreakdown($candidate, $job);

        $this->assertArrayHasKey('technical_skills', $breakdown);
        $this->assertArrayHasKey('location', $breakdown);
    }

    /**
     * TODO: Once you add real skills to the User entity, write a test that:
     * - Creates a candidate with skills ['php', 'symfony', 'docker']
     * - Creates a job requiring ['php', 'symfony']
     * - Asserts that TechnicalSkillScorer returns 100 (perfect match)
     */
    public function testPerfectSkillMatchScores100(): void
    {
        $this->markTestIncomplete('Implement after adding $skills to User entity.');
    }
}
