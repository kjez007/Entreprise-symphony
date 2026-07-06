<?php

namespace App\Repository;

use App\Entity\Demande;
use App\Entity\Employee;
use App\Entity\Superior;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Demande>
 */
class DemandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Demande::class);
    }

    public function save(Demande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Demande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByEmployee(Employee $employee): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.employee = :employee')
            ->setParameter('employee', $employee)
            ->orderBy('d.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findBySuperior(Superior $superior): array
    {
        return $this->createQueryBuilder('d')
            ->innerJoin('d.superiors', 's')
            ->where('s.id = :superior')
            ->setParameter('superior', $superior->getId())
            ->orderBy('d.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findEnAttenteBySuperior(Superior $superior): array
    {
        return $this->createQueryBuilder('d')
            ->innerJoin('d.superiors', 's')
            ->where('s.id = :superior')
            ->andWhere('d.statut = :statut')
            ->setParameter('superior', $superior->getId())
            ->setParameter('statut', Demande::STATUT_EN_ATTENTE)
            ->orderBy('d.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
