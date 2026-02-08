<?php

namespace App\Repository;

use App\Entity\CombatSubmission;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CombatSubmission>
 */
class CombatSubmissionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CombatSubmission::class);
    }

    /**
     * Find latest submission for a participant
     */
    public function findLatestByParticipant(int $participantId): ?CombatSubmission
    {
        return $this->createQueryBuilder('cs')
            ->andWhere('cs.participant = :participantId')
            ->andWhere('cs.isLatest = true')
            ->setParameter('participantId', $participantId)
            ->orderBy('cs.submittedAt', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Find all submissions for a participant
     */
    public function findAllByParticipant(int $participantId): array
    {
        return $this->createQueryBuilder('cs')
            ->andWhere('cs.participant = :participantId')
            ->setParameter('participantId', $participantId)
            ->orderBy('cs.submittedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}