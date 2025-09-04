<?php

namespace App\Repository;

use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Student>
 */
class StudentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Student::class);
    }

    public function countByStudentsByClass(): array
    {
        return $this->createQueryBuilder('s')
            ->select('c.name AS classe, COUNT(s.id) AS total')
            ->join('s.classe', 'c')
            ->groupBy('c.name')
            ->getQuery()
            ->getResult()
        ;
    }

    public function countByStudentsByGender(): array
    {
        return $this->createQueryBuilder('s')
            ->select('s.gender, COUNT(s.id) AS total')
            ->groupBy('s.gender')
            ->getQuery()
            ->getResult()
        ;
    }
}
