<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(User $entity, bool $flush = true): void
    {
        $this->_em->persist($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function remove(User $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // /**
    //  * @return User[] Returns an array of User objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('u.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?User
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
    public function updateRating(int $userId, int $animeId, float $rating): void
{
    $conn = $this->getEntityManager()->getConnection();
    
    $sql = '
        UPDATE user_rated_animes 
        SET rating = :rating 
        WHERE user_id = :userId AND anime_id = :animeId
    ';
    $stmt = $conn->prepare($sql);
    $stmt->executeQuery([
        'rating' => $rating,
        'userId' => $userId,
        'animeId' => $animeId
    ]);
}

public function getUserRating(int $userId, int $animeId): ?float
{
    $conn = $this->getEntityManager()->getConnection();
    
    $sql = 'SELECT rating FROM user_rated_animes 
            WHERE user_id = :userId AND anime_id = :animeId';
    $stmt = $conn->prepare($sql);
    $result = $stmt->executeQuery([
        'userId' => $userId,
        'animeId' => $animeId
    ]);
    
    return $result->fetchOne() ? (float)$result->fetchOne() : null;
}
}
