<?php

namespace App\Repository;

use App\Entity\Anime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Anime>
 *
 * @method Anime|null find($id, $lockMode = null, $lockVersion = null)
 * @method Anime|null findOneBy(array $criteria, array $orderBy = null)
 * @method Anime[]    findAll()
 * @method Anime[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AnimeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Anime::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(Anime $entity, bool $flush = true): void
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
    public function remove(Anime $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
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
    
    $rating = $result->fetchOne();
    return $rating !== false ? (float)$rating : null;
}

public function updateAverageRating(int $animeId): void
{
    $conn = $this->getEntityManager()->getConnection();
    
    // Calculate new average
    $sql = 'SELECT AVG(rating), COUNT(rating) 
            FROM user_rated_animes 
            WHERE anime_id = :animeId';
    $stmt = $conn->prepare($sql);
    $result = $stmt->executeQuery(['animeId' => $animeId]);
    $data = $result->fetchAssociative();
    
    // Update anime entity
    $anime = $this->find($animeId);
    if ($anime) {
        $anime->setRating((float)$data['AVG(rating)']);
        $anime->setRatingCounts((int)$data['COUNT(rating)']);
        $this->getEntityManager()->flush();
    }
}
    // /**
    //  * @return Anime[] Returns an array of Anime objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('a.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Anime
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
