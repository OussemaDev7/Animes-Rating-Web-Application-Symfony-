<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;

class ProfileController extends AbstractController
{
    private $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    /**
     * @Route("/profile/edit", name="app_profile_edit")
     */
    public function edit(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Get the current user
        $user = $this->security->getUser();
        
        if (!$user) {
            $this->addFlash('error', 'You must be logged in to edit your profile.');
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle avatar upload
            $avatarFile = $form->get('avatarFile')->getData();
            
            if ($avatarFile) {
                $originalFilename = pathinfo($avatarFile->getClientOriginalName(), PATHINFO_FILENAME);
                // Sanitize filename without SluggerInterface
                $safeFilename = $this->sanitizeFilename($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$avatarFile->guessExtension();
                
                try {
                    // Use public/uploads directly instead of a parameter
                    $uploadsDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';
                    
                    $avatarFile->move(
                        $uploadsDirectory,
                        $newFilename
                    );
                    
                    // Update the user's avatar path
                    $user->setAvatar('/uploads/'.$newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'There was an error uploading your avatar.');
                }
            }
            
            // Save changes to the database
            $entityManager->flush();
            
            $this->addFlash('success', 'Your profile has been updated successfully!');
            return $this->redirectToRoute('app_profile_edit');
        }

        return $this->render('profile/edit.html.twig', [
            'profileForm' => $form->createView(),
            'user' => $user
        ]);
    }

    /**
     * Simple filename sanitizer to replace SluggerInterface
     */
    private function sanitizeFilename(string $filename): string
    {
        // Remove any character that is not a letter, digit, underscore, dash, or dot
        $filename = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename);
        // Replace multiple underscores with a single one
        $filename = preg_replace('/_+/', '_', $filename);
        // Trim underscores from beginning and end
        return trim($filename, '_');
    }

    /**
     * @Route("/profile/favorite-characters", name="app_favorite_characters")
     */
    public function favoriteCharacters(): Response
    {
        $user = $this->security->getUser();
        
        if (!$user) {
            $this->addFlash('error', 'You must be logged in to view your favorite characters.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('profile/favorite_characters.html.twig', [
            'characters' => $user->getFavoriteCharacters(),
        ]);
    }

    /**
     * @Route("/profile/favorite-animes", name="app_favorite_animes")
     */
    public function favoriteAnimes(): Response
    {
        $user = $this->security->getUser();
        
        if (!$user) {
            $this->addFlash('error', 'You must be logged in to view your favorite animes.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('profile/favorite_animes.html.twig', [
            'animes' => $user->getFavoriteAnimes(),
        ]);
    }

    /**
     * @Route("/profile/watch-later", name="app_watch_later")
     */
    public function watchLater(): Response
    {
        $user = $this->security->getUser();
        
        if (!$user) {
            $this->addFlash('error', 'You must be logged in to view your watch later list.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('profile/watch_later.html.twig', [
            'animes' => $user->getToBeWatchedAnimes(),
        ]);
    }

    /**
     * @Route("/profile/finished-animes", name="app_finished_animes")
     */
    public function finishedAnimes(): Response
    {
        $user = $this->security->getUser();
        
        if (!$user) {
            $this->addFlash('error', 'You must be logged in to view your finished animes.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('profile/finished_animes.html.twig', [
            'animes' => $user->getFinishedAnimes(),
        ]);
    }
}
