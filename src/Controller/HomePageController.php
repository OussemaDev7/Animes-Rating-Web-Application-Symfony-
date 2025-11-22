<?php

namespace App\Controller;

use App\Entity\Anime;
use App\Entity\Character;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomePageController extends AbstractController
{
    /**
     * @Route("/", name="app_home")
     */
    public function index(EntityManagerInterface $em): Response
    {
        // Get random anime banners for carousel - FIXED to avoid RAND() function
        $animeRepo = $em->getRepository(Anime::class);
        $allBannerAnimes = $animeRepo->createQueryBuilder('a')
            ->where('a.banner IS NOT NULL')
            ->getQuery()
            ->getResult();
            
        // Shuffle the results to get random animes
        shuffle($allBannerAnimes);
        // Take only the first 5 (or fewer if there aren't 5 available)
        $carouselAnimes = array_slice($allBannerAnimes, 0, 5);
            
        // Get top ongoing animes
        $topOngoingAnimes = $animeRepo->createQueryBuilder('a')
            ->where('a.status = :status')
            ->setParameter('status', 'Ongoing')
            ->orderBy('a.rating', 'DESC')
            ->setMaxResults(24)
            ->getQuery()
            ->getResult();
            
        // Get top animes of all time
        $topAllTimeAnimes = $animeRepo->createQueryBuilder('a')
            ->orderBy('a.rating', 'DESC')
            ->setMaxResults(24)
            ->getQuery()
            ->getResult();
            
        // Get upcoming animes
        $upcomingAnimes = $animeRepo->createQueryBuilder('a')
            ->where('a.status = :status')
            ->setParameter('status', 'Announced')
            ->orderBy('a.rating', 'DESC')
            ->setMaxResults(24)
            ->getQuery()
            ->getResult();
            
        // Get top characters
        $topCharacters = $em->getRepository(Character::class)
            ->createQueryBuilder('c')
            ->orderBy('c.rating', 'DESC')
            ->setMaxResults(24)
            ->getQuery()
            ->getResult();
            
        return $this->render('home/index.html.twig', [
            'carouselAnimes' => $carouselAnimes,
            'topOngoingAnimes' => $topOngoingAnimes,
            'topAllTimeAnimes' => $topAllTimeAnimes,
            'upcomingAnimes' => $upcomingAnimes,
            'topCharacters' => $topCharacters,
        ]);
    }
    
    /**
     * @Route("/ongoing-animes", name="app_ongoing_animes")
     */
    public function ongoingAnimes(Request $request, EntityManagerInterface $em): Response
    {
        $searchTerm = $request->query->get('search', '');
        
        $queryBuilder = $em->getRepository(Anime::class)
            ->createQueryBuilder('a')
            ->where('a.status = :status')
            ->setParameter('status', 'Ongoing')
            ->orderBy('a.rating', 'DESC');
            
        // Apply search filter if search term is provided
        if (!empty($searchTerm)) {
            $queryBuilder
                ->andWhere('a.title LIKE :searchTerm')
                ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }
        
        $animes = $queryBuilder->getQuery()->getResult();
            
        return $this->render('anime/ongoing_animes.html.twig', [
            'animes' => $animes,
            'title' => 'Top Ongoing Animes',
            'searchTerm' => $searchTerm
        ]);
    }
    
    /**
     * @Route("/top-animes", name="app_top_animes")
     */
    public function topAnimes(Request $request, EntityManagerInterface $em): Response
    {
        $searchTerm = $request->query->get('search', '');
        
        $queryBuilder = $em->getRepository(Anime::class)
            ->createQueryBuilder('a')
            ->orderBy('a.rating', 'DESC');
            
        // Apply search filter if search term is provided
        if (!empty($searchTerm)) {
            $queryBuilder
                ->where('a.title LIKE :searchTerm')
                ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }
        
        $animes = $queryBuilder->getQuery()->getResult();
            
        return $this->render('anime/top_animes.html.twig', [
            'animes' => $animes,
            'title' => 'Top Animes of All Time',
            'searchTerm' => $searchTerm
        ]);
    }
    
    /**
     * @Route("/upcoming-animes", name="app_upcoming_animes")
     */
    public function upcomingAnimes(Request $request, EntityManagerInterface $em): Response
    {
        $searchTerm = $request->query->get('search', '');
        
        $queryBuilder = $em->getRepository(Anime::class)
            ->createQueryBuilder('a')
            ->where('a.status = :status')
            ->setParameter('status', 'Announced')
            ->orderBy('a.rating', 'DESC');
            
        // Apply search filter if search term is provided
        if (!empty($searchTerm)) {
            $queryBuilder
                ->andWhere('a.title LIKE :searchTerm')
                ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }
        
        $animes = $queryBuilder->getQuery()->getResult();
            
        return $this->render('anime/upcoming_animes.html.twig', [
            'animes' => $animes,
            'title' => 'Upcoming Animes',
            'searchTerm' => $searchTerm
        ]);
    }
    
    /**
     * @Route("/top-characters", name="app_top_characters")
     */
    public function topCharacters(Request $request, EntityManagerInterface $em): Response
    {
        $searchTerm = $request->query->get('search', '');
        
        $queryBuilder = $em->getRepository(Character::class)
            ->createQueryBuilder('c')
            ->orderBy('c.rating', 'DESC');
            
        // Apply search filter if search term is provided
        if (!empty($searchTerm)) {
            $queryBuilder
                ->where('c.name LIKE :searchTerm')
                ->orWhere('c.nickname LIKE :searchTerm')
                ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }
        
        $characters = $queryBuilder->getQuery()->getResult();
            
        return $this->render('character/top_characters.html.twig', [
            'characters' => $characters,
            'title' => 'Top Characters',
            'searchTerm' => $searchTerm
        ]);
    }
    /**
* @Route("/anime/{id}", name="app_anime_details", requirements={"id"="\d+"})
*/
public function animeDetails(Anime $anime): Response
{
    return $this->render('anime/animeDetails.html.twig', [
        'anime' => $anime,
        'title' => $anime->getTitle()
    ]);
}

/**
* @Route("/character/{id}", name="app_character_details", requirements={"id"="\d+"})
*/
public function characterDetails(Character $character): Response
{
    return $this->render('character/characterDetails.html.twig', [
        'character' => $character,
        'title' => $character->getName()
    ]);
}
}
