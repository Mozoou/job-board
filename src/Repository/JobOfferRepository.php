<?php

namespace App\Repository;

use App\Entity\JobOffer;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * CERTIFICATION TOPIC: Custom Doctrine queries with QueryBuilder.
 *
 * Read: https://symfony.com/doc/current/doctrine.html#querying-for-objects-the-repository
 */
class JobOfferRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, JobOffer::class);
    }

    /**
     * Find all open job offers, newest first.
     */
    public function findAllOpen(): array
    {
        return $this->createQueryBuilder('j')
            ->where('j.status = :status')
            ->setParameter('status', 'open')
            ->orderBy('j.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all job offers posted by a specific recruiter.
     */
    public function findByRecruiter(User $recruiter): array
    {
        return $this->createQueryBuilder('j')
            ->where('j.recruiter = :recruiter')
            ->setParameter('recruiter', $recruiter)
            ->orderBy('j.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Search job offers by title or location keyword.
     *
     * CERTIFICATION TOPIC: LIKE queries with QueryBuilder.
     */
    public function search(string $keyword): array
    {
        $keyword = '%' . strtolower($keyword) . '%';

        return $this->createQueryBuilder('j')
            ->where('j.status = :status')
            ->andWhere('LOWER(j.title) LIKE :keyword OR LOWER(j.location) LIKE :keyword')
            ->setParameter('status', 'open')
            ->setParameter('keyword', $keyword)
            ->orderBy('j.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find job offers that require a specific skill.
     *
     * CERTIFICATION TOPIC: JSON field querying with Doctrine.
     * Note: JSON_CONTAINS is not in standard DQL — you may need the
     * beberlei/doctrineextensions package for this, or use a native query.
     *
     * For now this uses a simple LIKE on the JSON column (works for simple cases).
     */
    public function findByRequiredSkill(string $skill): array
    {
        return $this->createQueryBuilder('j')
            ->where('j.status = :status')
            ->andWhere('j.requiredSkills LIKE :skill')
            ->setParameter('status', 'open')
            ->setParameter('skill', '%"' . $skill . '"%')
            ->getQuery()
            ->getResult();
    }

    /**
     * Count open jobs per location — useful for a stats endpoint.
     *
     * CERTIFICATION TOPIC: Aggregate DQL queries.
     */
    public function countByLocation(): array
    {
        return $this->createQueryBuilder('j')
            ->select('j.location, COUNT(j.id) as total')
            ->where('j.status = :status')
            ->setParameter('status', 'open')
            ->groupBy('j.location')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
