<?php

namespace App\Repository;

use App\Entity\Application;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * CERTIFICATION TOPIC: Doctrine QueryBuilder + custom repository methods.
 *
 * Read: https://symfony.com/doc/current/doctrine.html#querying-for-objects
 */
class ApplicationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Application::class);
    }

    /**
     * Find all applications for a recruiter's job offers.
     * Uses DQL JOIN to traverse the relation: Application → JobOffer → Recruiter.
     */
    public function findByRecruiter(User $recruiter): array
    {
        return $this->createQueryBuilder('a')
            ->join('a.jobOffer', 'j')
            ->where('j.recruiter = :recruiter')
            ->setParameter('recruiter', $recruiter)
            ->orderBy('a.appliedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find top-scoring applications for a job offer.
     */
    public function findTopByJobOffer(int $jobOfferId, int $limit = 10): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.jobOffer = :jobId')
            ->setParameter('jobId', $jobOfferId)
            ->orderBy('a.matchingScore', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
