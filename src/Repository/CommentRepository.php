<?php

namespace App\Repository;

use App\Entity\Comment;
use App\Entity\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    public function findForPaginationFilter(): Query
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.course', 'co')
            ->addSelect('co')
            ->leftJoin('c.user', 'u')
            ->addSelect('u')
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery();
    }

    public function findByCourse(Course $course): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.user', 'u')
            ->addSelect('u')
            ->andWhere('c.course = :course')
            ->andWhere('c.isDisabled = false')
            ->setParameter('course', $course)
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getAverageRating(Course $course): ?float
    {
        $result = $this->createQueryBuilder('c')
            ->select('AVG(c.rating) as average')
            ->andWhere('c.course = :course')
            ->andWhere('c.isDisabled = false')
            ->setParameter('course', $course)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? round((float) $result, 1) : null;
    }
}
