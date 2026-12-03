<?php

namespace App\Repository;

use App\Entity\ContactMessage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ContactMessage>
 */
class ContactMessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContactMessage::class);
    }

    public function findForPaginationFilter(): Query
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.recipient', 'r')
            ->addSelect('r')
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery();
    }
}
