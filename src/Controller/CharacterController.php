<?php

namespace App\Controller;

use App\Entity\Character;
use App\Form\CharacterType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

/**
 * @Route("/character")
 */
class CharacterController extends AbstractController
{
    private $uploadDirectory;

    public function __construct(string $uploadDirectory)
    {
        $this->uploadDirectory = $uploadDirectory;
    }

    /**
     * @Route("/new", name="app_character_new", methods={"GET", "POST"})
     * @IsGranted("ROLE_ADMIN")
     */
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $character = new Character();
        // Set default values for rating fields
        $character->setRating(0.0);
        $character->setRatingCounts(0);
        
        $form = $this->createForm(CharacterType::class, $character);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle image file upload
            if ($imageFile = $form->get('imageFile')->getData()) {
                $newFilename = uniqid() . '.' . $imageFile->guessExtension();
                try {
                    $imageFile->move($this->uploadDirectory, $newFilename);
                    $character->setImage('/uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload character image: ' . $e->getMessage());
                    return $this->render('character/newCharacter.html.twig', [
                        'form' => $form->createView(),
                    ]);
                }
            }

            // Ensure rating fields are set to default values (in case they were modified)
            $character->setRating(0.0);
            $character->setRatingCounts(0);

            $em->persist($character);
            $em->flush();

            $this->addFlash('success', 'Character added successfully!');
            return $this->redirectToRoute('app_character_list');
        }

        return $this->render('character/newCharacter.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/edit/{id}", name="app_character_edit", methods={"GET", "POST"})
     * @IsGranted("ROLE_ADMIN")
     */
    public function edit(Request $request, EntityManagerInterface $em, Character $character): Response
    {
        // Store original rating values
        $originalRating = $character->getRating();
        $originalRatingCounts = $character->getRatingCounts();
        
        $form = $this->createForm(CharacterType::class, $character);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle image file upload
            if ($imageFile = $form->get('imageFile')->getData()) {
                $newFilename = uniqid() . '.' . $imageFile->guessExtension();
                try {
                    $imageFile->move($this->uploadDirectory, $newFilename);
                    $character->setImage('/uploads/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload character image: ' . $e->getMessage());
                    return $this->render('character/editCharacter.html.twig', [
                        'form' => $form->createView(),
                        'character' => $character,
                    ]);
                }
            }

            // Restore original rating values to prevent manual editing
            $character->setRating($originalRating);
            $character->setRatingCounts($originalRatingCounts);

            $em->flush();

            $this->addFlash('success', 'Character updated successfully!');
            return $this->redirectToRoute('app_character_list');
        }

        return $this->render('character/editCharacter.html.twig', [
            'form' => $form->createView(),
            'character' => $character,
        ]);
    }

    /**
     * @Route("/delete/{id}", name="app_character_delete", methods={"DELETE"})
     * @IsGranted("ROLE_ADMIN")
     */
    public function delete(EntityManagerInterface $em, Character $character): JsonResponse
    {
        try {
            // Clear all ManyToMany relationships
            foreach ($character->getAnime() as $anime) {
                $character->removeAnime($anime);
            }
            foreach ($character->getUsersFavorites() as $userFavorite) {
                $character->removeUsersFavorite($userFavorite);
            }

            // Remove the character
            $em->remove($character);
            $em->flush();
            return new JsonResponse(['message' => 'Character deleted successfully'], 200);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => 'Failed to delete character: ' . $e->getMessage()], 500);
        }
    }

    /**
     * @Route("/list", name="app_character_list", methods={"GET"})
     */
    public function list(Request $request, EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(Character::class);
        $queryBuilder = $repository->createQueryBuilder('c');
        
        // Handle search
        $searchTerm = $request->query->get('search', '');
        if (!empty($searchTerm)) {
            $queryBuilder
                ->where('c.name LIKE :searchTerm')
                ->orWhere('c.nickname LIKE :searchTerm')
                ->orWhere('c.description LIKE :searchTerm')
                ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }
        
        // Handle sorting
        $sortField = $request->query->get('sort', 'name');
        $sortDirection = $request->query->get('direction', 'asc');
        
        // Validate sort field to prevent SQL injection
        $allowedSortFields = ['name', 'nickname', 'gender', 'age', 'rating'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'name'; // Default to name if invalid field
        }
        
        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc'; // Default to ascending if invalid
        }
        
        $queryBuilder->orderBy('c.' . $sortField, $sortDirection);
        
        $characters = $queryBuilder->getQuery()->getResult();
        
        return $this->render('character/character_list.html.twig', [
            'characters' => $characters,
            'currentSort' => $sortField,
            'currentDirection' => $sortDirection,
            'searchTerm' => $searchTerm
        ]);
    }

/**
 * @Route("/{id}/rate", name="character_rate", methods={"POST"})
 * @IsGranted("IS_AUTHENTICATED_FULLY")
 */
public function rateCharacter(Request $request, Character $character, EntityManagerInterface $em): JsonResponse
{
    $rating = $request->request->get('rating');

    // Allow 1–10, not just 1–5
    if (!is_numeric($rating) || $rating < 1 || $rating > 10) {
        return $this->json([
            'success' => false,
            'message' => 'Invalid rating. Must be between 1 and 10.'
        ], 400);
    }

    $rating = (float) $rating;
    $user   = $this->getUser();

    $currentRating    = $character->getRating();
    $currentCount     = $character->getRatingCounts();
    $newRating        = ($currentRating * $currentCount + $rating) / ($currentCount + 1);

    $character
        ->setRating($newRating)
        ->setRatingCounts($currentCount + 1);


    $em->flush();

    return $this->json([
        'success'   => true,
        'message'   => 'Thanks for rating!',
        'newRating' => number_format($newRating, 1),
        'ratingCount' => $currentCount + 1
    ]);
}

/**
 * @Route("/{id}/add-favorite", name="character_add_favorite", methods={"POST"})
 * @IsGranted("IS_AUTHENTICATED_FULLY")
 */
public function addToFavorites(Character $character, EntityManagerInterface $em): JsonResponse
{
    $user = $this->getUser();
    if (!$user->getFavoriteCharacters()->contains($character)) {
        $user->addFavoriteCharacter($character);
        $em->flush();
    }

    return $this->json([
        'message' => 'Added to favorites!',
        'newText' => '✖ Remove from Favorites',
        'btnClass' => 'btn-outline-danger'
    ]);
}

/**
 * @Route("/{id}/remove-favorite", name="character_remove_favorite", methods={"POST"})
 * @IsGranted("IS_AUTHENTICATED_FULLY")
 */
public function removeFromFavorites(Character $character, EntityManagerInterface $em): JsonResponse
{
    $user = $this->getUser();
    if ($user->getFavoriteCharacters()->contains($character)) {
        $user->removeFavoriteCharacter($character);
        $em->flush();
    }

    return $this->json([
        'message' => 'Removed from favorites!',
        'newText' => '♥ Add to Favorites',
        'btnClass' => 'btn-danger'
    ]);
}


}
