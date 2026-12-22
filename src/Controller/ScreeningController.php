<?php

namespace App\Controller;

use App\Entity\Screening;
use App\Entity\User;
use App\Form\ScreeningType;
use App\Repository\ScreeningRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/screening')]
final class ScreeningController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route(name: 'app_screening_index', methods: ['GET'])]
    public function index(ScreeningRepository $screeningRepository): Response
    {
        return $this->render('screening/index.html.twig', [
            'screenings' => $screeningRepository->findAll(),
            // Affichage des scéances à partir de la date d'aujourdhui
            /*'screenings' => $screeningRepository->findUpcomingScreenings(), */
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/new', name: 'app_screening_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $screening = new Screening();
        $form = $this->createForm(ScreeningType::class, $screening);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($screening);
            $entityManager->flush();

            return $this->redirectToRoute('app_screening_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('screening/new.html.twig', [
            'screening' => $screening,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id<\d+>}', name: 'app_screening_show', methods: ['GET'])]
    public function show(Screening $screening): Response
    {
        return $this->render('screening/show.html.twig', [
            'screening' => $screening,
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id<\d+>}/edit', name: 'app_screening_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Screening $screening, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ScreeningType::class, $screening);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_screening_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('screening/edit.html.twig', [
            'screening' => $screening,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id<\d+>}', name: 'app_screening_delete', methods: ['POST'])]
    public function delete(Request $request, Screening $screening, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$screening->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($screening);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_screening_index', [], Response::HTTP_SEE_OTHER);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id<\d+>}/register', name: 'app_screening_register', methods: ['POST'])]
    public function register(Request $request, Screening $screening, EntityManagerInterface $entityManager): Response {

        // Récupérer l'utilisateur connecté
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        // Vérifier le token CSRF
        if (!$this->isCsrfTokenValid(
            'register'.$screening->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        // Vérifier si l'utilisateur est déjà inscrit
        if ($user->getScreenings()->contains($screening)) {
            $this->addFlash('warning', 'Vous êtes déjà inscrit à cette séance.');

            return $this->redirectToRoute('app_screening_index');
        }

        // Vérifier le nombre de places disponibles
        if ($screening->getUsers()->count() >= $screening->getPlaces()) {
            $this->addFlash('danger', 'Cette séance est complète.');

            return $this->redirectToRoute('app_screening_index');
        }

        // Ajouter la séance à l'utilisateur
        $user->addScreening($screening);

        $entityManager->flush();

        $this->addFlash('success', 'Votre inscription est confirmée !');

        return $this->redirectToRoute('app_screening_index');
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id<\d+>}/unregister', name: 'app_screening_unregister', methods: ['POST'])]
    public function unregister(
        Request $request,
        Screening $screening,
        EntityManagerInterface $entityManager
    ): Response {

        // Récupérer l'utilisateur connecté
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        // Vérifier le token CSRF
        if (!$this->isCsrfTokenValid(
            'unregister'.$screening->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        // Vérifier si l'utilisateur est inscrit
        if (!$screening->getUsers()->contains($user)) {
            $this->addFlash('warning', 'Vous n’êtes pas inscrit à cette séance.');

            return $this->redirectToRoute('app_screening_index');
        }

        // Retirer l'utilisateur de la séance
        $screening->removeUser($user);

        $entityManager->flush();

        $this->addFlash('success', 'Votre désinscription est confirmée !');

        return $this->redirectToRoute('app_screening_index');
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/my-screenings', name: 'app_my_screenings', methods: ['GET'])]
    public function myScreenings(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('screening/my_screenings.html.twig', [
            'screenings' => $user->getScreenings(),
        ]);
    }
}
