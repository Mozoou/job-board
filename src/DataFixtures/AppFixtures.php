<?php

namespace App\DataFixtures;

use App\Entity\Application;
use App\Entity\JobOffer;
use App\Entity\User;
use App\Matching\MatchingService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Dev fixtures — loads sample data so you can test endpoints immediately.
 *
 * Run: php bin/console doctrine:fixtures:load
 *
 * Creates:
 *   - 1 recruiter:  recruiter@test.com / password123
 *   - 2 candidates: candidate1@test.com / password123
 *                   candidate2@test.com / password123
 *   - 3 job offers
 *   - 2 applications with matching scores
 */
class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
        private readonly MatchingService $matchingService,
    ) {}

    public function load(ObjectManager $manager): void
    {
        // --- Recruiter ---
        $recruiter = new User();
        $recruiter->setEmail('recruiter@test.com');
        $recruiter->setFirstName('Alice');
        $recruiter->setLastName('Martin');
        $recruiter->setRole('ROLE_RECRUITER');
        $recruiter->setPassword($this->hasher->hashPassword($recruiter, 'password123'));
        $manager->persist($recruiter);

        // --- Candidates ---
        $candidate1 = new User();
        $candidate1->setEmail('candidate1@test.com');
        $candidate1->setFirstName('Bob');
        $candidate1->setLastName('Dupont');
        $candidate1->setRole('ROLE_CANDIDATE');
        $candidate1->setPassword($this->hasher->hashPassword($candidate1, 'password123'));
        $manager->persist($candidate1);

        $candidate2 = new User();
        $candidate2->setEmail('candidate2@test.com');
        $candidate2->setFirstName('Clara');
        $candidate2->setLastName('Petit');
        $candidate2->setRole('ROLE_CANDIDATE');
        $candidate2->setPassword($this->hasher->hashPassword($candidate2, 'password123'));
        $manager->persist($candidate2);

        // --- Job Offers ---
        $job1 = new JobOffer();
        $job1->setTitle('Symfony Developer');
        $job1->setDescription('We are looking for an experienced Symfony developer to join our team.');
        $job1->setLocation('Paris');
        $job1->setContractType('full-time');
        $job1->setSalaryMin(45000);
        $job1->setSalaryMax(65000);
        $job1->setRequiredSkills(['php', 'symfony', 'doctrine', 'docker']);
        $job1->setRecruiter($recruiter);
        $manager->persist($job1);

        $job2 = new JobOffer();
        $job2->setTitle('Backend PHP Engineer');
        $job2->setDescription('Join our startup as a backend engineer. Remote-friendly.');
        $job2->setLocation('Remote');
        $job2->setContractType('full-time');
        $job2->setSalaryMin(40000);
        $job2->setSalaryMax(55000);
        $job2->setRequiredSkills(['php', 'mysql', 'api']);
        $job2->setRecruiter($recruiter);
        $manager->persist($job2);

        $job3 = new JobOffer();
        $job3->setTitle('Symfony Intern');
        $job3->setDescription('6-month internship for a motivated Symfony learner.');
        $job3->setLocation('Lyon');
        $job3->setContractType('internship');
        $job3->setRequiredSkills(['php', 'symfony']);
        $job3->setRecruiter($recruiter);
        $manager->persist($job3);

        // Flush jobs before creating applications (need IDs)
        $manager->flush();

        // --- Applications ---
        $app1 = new Application();
        $app1->setCandidate($candidate1);
        $app1->setJobOffer($job1);
        $app1->setCoverLetter('I have 3 years of Symfony experience and love clean architecture.');
        $this->matchingService->applyScore($app1);
        $manager->persist($app1);

        $app2 = new Application();
        $app2->setCandidate($candidate2);
        $app2->setJobOffer($job1);
        $app2->setCoverLetter('Recently completed my Symfony certification. Excited to join!');
        $this->matchingService->applyScore($app2);
        $manager->persist($app2);

        $manager->flush();

        echo "\n✓ Fixtures loaded:\n";
        echo "  recruiter@test.com   / password123  (ROLE_RECRUITER)\n";
        echo "  candidate1@test.com  / password123  (ROLE_CANDIDATE)\n";
        echo "  candidate2@test.com  / password123  (ROLE_CANDIDATE)\n";
        echo "  3 job offers, 2 applications\n\n";
    }
}
