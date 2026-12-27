<?php

namespace App\Repository;

use App\Entity\Employee;
use App\Entity\Training;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Training>
 *
 * @method Training|null find($id, $lockMode = null, $lockVersion = null)
 * @method Training|null findOneBy(array $criteria, array $orderBy = null)
 * @method Training[]    findAll()
 * @method Training[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TrainingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Training::class);
    }

//    /**
//     * @return Training[] Returns an array of Training objects
//     */
    public function findAvailableOrSubscribed(Employee $employee): array
    {
        return $this->createQueryBuilder('t')
            ->Where(':employee MEMBER OF t.employees')
            ->orWhere('t.places = -1')
            ->orWhere('t.places > SIZE(t.employees)')
            ->setParameter('employee', $employee)
            ->getQuery()
            ->getResult()
        ;
   }

//    public function findOneBySomeField($value): ?Training
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
