<?php

namespace App\Controller;

use App\Entity\Anime;
use App\Form\AnimeType;
use App\Repository\AnimeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

/**
 * @Route("/anime")
 */
class AnimeController extends AbstractController
{
    private $uploadDirectory;

    public function __construct(string $uploadDirectory)
    {
        $this->uploadDirectory = $uploadDirectory;
    }

    /**
     * @Route("/new", name="app_anime_new", methods={"GET", "POST"})
     * @IsGranted("ROLE_ADMIN")
     */
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $anime = new Anime();
        $form = $this->createForm(AnimeType::class, $anime);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle poster file upload
            if ($posterFile = $anime->getPosterFile()) {
                $newFilename = uniqid() . '.' . $posterFile->guessExtension();
                try {
                    $posterFile->move($this->uploadDirectory, $newFilename);
                    $anime->setPoster('/uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload poster image: ' . $e->getMessage());
                    return $this->render('anime/newAnime.html.twig', [
                        'form' => $form->createView(),
                    ]);
                }
            }

            // Handle banner file upload
            if ($bannerFile = $anime->getBannerFile()) {
                $newFilename = uniqid() . '.' . $bannerFile->guessExtension();
                try {
                    $bannerFile->move($this->uploadDirectory, $newFilename);
                    $anime->setBanner('/uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload banner image: ' . $e->getMessage());
                    return $this->render('anime/newAnime.html.twig', [
                        'form' => $form->createView(),
                    ]);
                }
            }

            $em->persist($anime);
            $em->flush();

            $this->addFlash('success', 'Anime added successfully!');
            return $this->redirectToRoute('app_anime_list');
        }

        return $this->render('anime/newAnime.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/edit/{id}", name="app_anime_edit", methods={"GET", "POST"})
     * @IsGranted("ROLE_ADMIN")
     */
    public function edit(Request $request, EntityManagerInterface $em, Anime $anime): Response
    {
        $form = $this->createForm(AnimeType::class, $anime);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle poster file upload
            if ($posterFile = $anime->getPosterFile()) {
                $newFilename = uniqid() . '.' . $posterFile->guessExtension();
                try {
                    $posterFile->move($this->uploadDirectory, $newFilename);
                    $anime->setPoster('/uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload poster image: ' . $e->getMessage());
                    return $this->render('anime/editAnime.html.twig', [
                        'form' => $form->createView(),
                        'anime' => $anime,
                    ]);
                }
            }

            // Handle banner file upload
            if ($bannerFile = $anime->getBannerFile()) {
                $newFilename = uniqid() . '.' . $bannerFile->guessExtension();
                try {
                    $bannerFile->move($this->uploadDirectory, $newFilename);
                    $anime->setBanner('/uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload banner image: ' . $e->getMessage());
                    return $this->render('anime/editAnime.html.twig', [
                        'form' => $form->createView(),
                        'anime' => $anime,
                    ]);
                }
            }

            $em->flush();

            $this->addFlash('success', 'Anime updated successfully!');
            return $this->redirectToRoute('app_anime_list');
        }

        return $this->render('anime/editAnime.html.twig', [
            'form' => $form->createView(),
            'anime' => $anime,
        ]);
    }

    /**
     * @Route("/delete/{id}", name="app_anime_delete", methods={"DELETE"})
     * @IsGranted("ROLE_ADMIN")
     */
    public function delete(EntityManagerInterface $em, Anime $anime): JsonResponse
    {
        try {
            // Clear all ManyToMany relationships
            foreach ($anime->getRaters() as $rater) {
                $anime->removeRater($rater);
            }
            foreach ($anime->getFavorites() as $favorite) {
                $anime->removeFavorite($favorite);
            }
            foreach ($anime->getWatchLater() as $watchLater) {
                $anime->removeWatchLater($watchLater);
            }
            foreach ($anime->getUsersFinished() as $userFinished) {
                $anime->removeUsersFinished($userFinished);
            }

            // Remove the anime
            $em->remove($anime);
            $em->flush();
            return new JsonResponse(['message' => 'Anime deleted successfully'], 200);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => 'Failed to delete anime: ' . $e->getMessage()], 500);
        }
    }

    /**
 * @Route("/list", name="app_anime_list", methods={"GET"})
 */
public function list(Request $request, EntityManagerInterface $em): Response
{
    $repository = $em->getRepository(Anime::class);
    $queryBuilder = $repository->createQueryBuilder('a');
    
    // Handle search
    $searchTerm = $request->query->get('search', '');
    if (!empty($searchTerm)) {
        $queryBuilder
            ->where('a.title LIKE :searchTerm')
            ->orWhere('a.description LIKE :searchTerm')
            ->orWhere('a.studio LIKE :searchTerm')
            ->setParameter('searchTerm', '%' . $searchTerm . '%');
    }
    
    // Handle sorting
    $sortField = $request->query->get('sort', 'title');
    $sortDirection = $request->query->get('direction', 'asc');
    
    // Validate sort field to prevent SQL injection
    $allowedSortFields = ['title', 'studio', 'releaseDate', 'episodes', 'status', 'rating'];
    if (!in_array($sortField, $allowedSortFields)) {
        $sortField = 'title'; // Default to title if invalid field
    }
    
    // Validate sort direction
    if (!in_array($sortDirection, ['asc', 'desc'])) {
        $sortDirection = 'asc'; // Default to ascending if invalid
    }
    
    $queryBuilder->orderBy('a.' . $sortField, $sortDirection);
    
    $animes = $queryBuilder->getQuery()->getResult();
    
    return $this->render('anime/anime_list.html.twig', [
        'animes' => $animes,
        'currentSort' => $sortField,
        'currentDirection' => $sortDirection,
        'searchTerm' => $searchTerm
    ]);
}

/**
 * @Route("/{id}", name="anime_details", methods={"GET"})
 */
public function show(Anime $anime, AnimeRepository $animeRepo): Response
{
    return $this->render('anime/animeDetails.html.twig', [
        'anime' => $anime
    ]);
}

/**
 * @Route("/{id}/rate", name="anime_rate", methods={"POST"})
 * @IsGranted("IS_AUTHENTICATED_FULLY")
 */
public function rateAnime(Request $request, Anime $anime, EntityManagerInterface $em): JsonResponse
{
    // Get the rating value from the request
    $rating = $request->request->get('rating');
    
    // Validate the rating
    if (!is_numeric($rating) || $rating < 1 || $rating > 10) {
        return $this->json([
            'success' => false,
            'message' => 'Invalid rating. Please provide a rating between 1 and 10.'
        ], 400);
    }
    
    // Convert to float/int as needed
    $rating = (float) $rating;
    
    // Get current user
    $user = $this->getUser();
    
    // Calculate new rating
    $currentRating = $anime->getRating();
    $currentRatingCount = $anime->getRatingCounts();
    
    // Calculate new rating using the formula:
    // (Current Rating × Current Rating Count + New Rating) ÷ (Current Rating Count + 1)
    $newRating = ($currentRating * $currentRatingCount + $rating) / ($currentRatingCount + 1);
    
    // Update anime entity
    $anime->setRating($newRating);
    $anime->setRatingCounts($currentRatingCount + 1);
    
    // Add user to raters if not already there
    if (!$user->getRatedAnimes()->contains($anime)) {
        $user->addRatedAnime($anime);
    }
    
    // Save changes
    $em->flush();
    
    return $this->json([
        'success' => true,
        'message' => 'Thank you for rating!',
        'newRating' => number_format($newRating, 1),
        'ratingCount' => $currentRatingCount + 1
    ]);
}

/**
     * @Route("/{id}/favorite", name="anime_add_favorite", methods={"POST"})
     * @IsGranted("IS_AUTHENTICATED_FULLY")
     */
    public function addToFavorites(Anime $anime, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if (!$user->getFavoriteAnimes()->contains($anime)) {
            $user->addFavoriteAnime($anime);
            $em->flush();
        }

        return $this->json([
            'message' => 'Added to favorites!',
            'newText' => '✖ Remove from Favorites',
            'btnClass' => 'btn-outline-danger'
        ]);
    }

    /**
     * @Route("/{id}/remove-favorite", name="anime_remove_favorite", methods={"POST"})
     * @IsGranted("IS_AUTHENTICATED_FULLY")
     */
    public function removeFromFavorites(Anime $anime, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if ($user->getFavoriteAnimes()->contains($anime)) {
            $user->removeFavoriteAnime($anime);
            $em->flush();
        }

        return $this->json([
            'message' => 'Removed from favorites!',
            'newText' => '♥ Add to Favorites',
            'btnClass' => 'btn-danger'
        ]);
    }

    // Similar updates for watch later and finished methods:
    // - Remove CSRF validation
    // - Keep @IsGranted
    // - Simplify response

    /**
     * @Route("/{id}/watch-later", name="anime_watch_later", methods={"POST"})
     * @IsGranted("IS_AUTHENTICATED_FULLY")
     */
    public function addToWatchLater(Anime $anime, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if (!$user->getToBeWatchedAnimes()->contains($anime)) {
            $user->addToBeWatchedAnime($anime);
            $em->flush();
        }

        return $this->json([
            'message' => 'Added to watch later!',
            'newText' => '✖ Remove from Watch Later',
            'btnClass' => 'btn-outline-warning'
        ]);
    }

    /**
     * @Route("/{id}/remove-watch-later", name="anime_remove_watch_later", methods={"POST"})
     * @IsGranted("IS_AUTHENTICATED_FULLY")
     */
    public function removeFromWatchLater(Anime $anime, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if ($user->getToBeWatchedAnimes()->contains($anime)) {
            $user->removeToBeWatchedAnime($anime);
            $em->flush();
        }

        return $this->json([
            'message' => 'Removed from watch later!',
            'newText' => '⏱ Watch Later',
            'btnClass' => 'btn-warning'
        ]);
    }

    /**
     * @Route("/{id}/finish", name="anime_finish", methods={"POST"})
     * @IsGranted("IS_AUTHENTICATED_FULLY")
     */
    public function addToFinished(Anime $anime, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if (!$user->getFinishedAnimes()->contains($anime)) {
            $user->addFinishedAnime($anime);
            $em->flush();
        }

        return $this->json([
            'message' => 'Added to watched list!',
            'newText' => '✖ Remove from Watched',
            'btnClass' => 'btn-outline-success'
        ]);
    }

    /**
     * @Route("/{id}/remove-finished", name="anime_remove_finished", methods={"POST"})
     * @IsGranted("IS_AUTHENTICATED_FULLY")
     */
    public function removeFromFinished(Anime $anime, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if ($user->getFinishedAnimes()->contains($anime)) {
            $user->removeFinishedAnime($anime);
            $em->flush();
        }

        return $this->json([
            'message' => 'Removed from watched list!',
            'newText' => '✔ Add to Watched',
            'btnClass' => 'btn-success'
        ]);
    }
}
