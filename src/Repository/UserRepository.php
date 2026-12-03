<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function findForPaginationFilter(?string $role = null): Query
    {
        $qb = $this->createQueryBuilder('u')
            ->orderBy('u.createdAt', 'DESC');

        if ($role === 'ROLE_USER') {
            $qb->andWhere('u.roles NOT LIKE :roleAdmin')
                ->andWhere('u.roles NOT LIKE :roleSuper')
                ->setParameter('roleAdmin', '%"ROLE_ADMIN"%')
                ->setParameter('roleSuper', '%"ROLE_SUPER_ADMIN"%');
        } elseif ($role === 'ROLE_ADMIN') {
            $qb->andWhere('u.roles LIKE :roleAdmin')
                ->andWhere('u.roles NOT LIKE :roleSuper')
                ->setParameter('roleAdmin', '%"ROLE_ADMIN"%')
                ->setParameter('roleSuper', '%"ROLE_SUPER_ADMIN"%');
        } elseif ($role === 'ROLE_SUPER_ADMIN') {
            $qb->andWhere('u.roles LIKE :roleSuper')
                ->setParameter('roleSuper', '%"ROLE_SUPER_ADMIN"%');
        }

        return $qb->getQuery();
    }

    public function findAdmins(): \Doctrine\ORM\QueryBuilder
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.roles LIKE :roleAdmin OR u.roles LIKE :roleSuper')
            ->setParameter('roleAdmin', '%ROLE_ADMIN%')
            ->setParameter('roleSuper', '%ROLE_SUPER_ADMIN%')
            ->orderBy('u.lastName', 'ASC');
    }
}
