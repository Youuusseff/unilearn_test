<?php

namespace App\Repository;

use App\Entity\CombatParticipant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CombatParticipant>
 */
class CombatParticipantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CombatParticipant::class);
    }

    /**
     * Find participants by user ID
     */
    public function findByUserId(int $userId): array
    {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.userId = :userId')
            ->setParameter('userId', $userId)
            ->leftJoin('cp.combat', 'c')
            ->addSelect('c')
            ->orderBy('cp.joinedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find participant by combat and user
     */
    public function findOneByCombatAndUser(int $combatId, int $userId): ?CombatParticipant
    {
        return $this->createQueryBuilder('cp')
            ->andWhere('cp.combat = :combatId')
            ->andWhere('cp.userId = :userId')
            ->setParameter('combatId', $combatId)
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
