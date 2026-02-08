<?php

namespace App\Controller;

use App\Entity\Combat;
use App\Entity\CombatParticipant;
use App\Repository\CombatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/combat')]
class CombatController extends AbstractController
{
    #[Route('/', name: 'combat_index', methods: ['GET'])]
    public function index(CombatRepository $combatRepository): Response
    {
        $combats = $combatRepository->findAllWithParticipants();

        return $this->render('combat/index.html.twig', [
            'combats' => $combats,
        ]);
    }

    #[Route('/new', name: 'combat_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $combat = new Combat();
            $combat->setTitle($request->request->get('title'));
            $combat->setDescription($request->request->get('description'));
            $combat->setLanguage($request->request->get('language'));
            $combat->setProjectSubject($request->request->get('projectSubject'));
            $combat->setStartDate(new \DateTime($request->request->get('startDate')));
            
            if ($request->request->get('endDate')) {
                $combat->setEndDate(new \DateTime($request->request->get('endDate')));
            }
            
            if ($request->request->get('durationHours')) {
                $combat->setDurationHours((int)$request->request->get('durationHours'));
            }
            
            $combat->setMaxParticipants((int)$request->request->get('maxParticipants', 2));
            $combat->setStatus('pending');

            $entityManager->persist($combat);
            $entityManager->flush();

            $this->addFlash('success', 'Combat créé avec succès!');
            return $this->redirectToRoute('combat_index');
        }

        return $this->render('combat/new.html.twig');
    }

    #[Route('/{id}', name: 'combat_show', methods: ['GET'])]
    public function show(Combat $combat): Response
    {
        return $this->render('combat/show.html.twig', [
            'combat' => $combat,
        ]);
    }

    #[Route('/{id}/edit', name: 'combat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Combat $combat, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $combat->setTitle($request->request->get('title'));
            $combat->setDescription($request->request->get('description'));
            $combat->setLanguage($request->request->get('language'));
            $combat->setProjectSubject($request->request->get('projectSubject'));
            $combat->setStartDate(new \DateTime($request->request->get('startDate')));
            
            if ($request->request->get('endDate')) {
                $combat->setEndDate(new \DateTime($request->request->get('endDate')));
            }
            
            if ($request->request->get('durationHours')) {
                $combat->setDurationHours((int)$request->request->get('durationHours'));
            }
            
            $combat->setMaxParticipants((int)$request->request->get('maxParticipants'));
            $combat->setStatus($request->request->get('status'));

            $entityManager->flush();

            $this->addFlash('success', 'Combat modifié avec succès!');
            return $this->redirectToRoute('combat_show', ['id' => $combat->getId()]);
        }

        return $this->render('combat/edit.html.twig', [
            'combat' => $combat,
        ]);
    }

    #[Route('/{id}/delete', name: 'combat_delete', methods: ['POST'])]
    public function delete(Request $request, Combat $combat, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$combat->getId(), $request->request->get('_token'))) {
            $entityManager->remove($combat);
            $entityManager->flush();
            $this->addFlash('success', 'Combat supprimé avec succès!');
        }

        return $this->redirectToRoute('combat_index');
    }

    #[Route('/{id}/join', name: 'combat_join', methods: ['POST'])]
    public function join(Combat $combat, EntityManagerInterface $entityManager): Response
    {
        // For now, we'll use a hardcoded user ID. Replace with actual authenticated user later
        $userId = 1; // TODO: Get from authenticated user

        // Check if combat is full
        if ($combat->getParticipants()->count() >= $combat->getMaxParticipants()) {
            $this->addFlash('error', 'Ce combat est complet!');
            return $this->redirectToRoute('combat_show', ['id' => $combat->getId()]);
        }

        // Check if user already joined
        foreach ($combat->getParticipants() as $participant) {
            if ($participant->getUserId() === $userId) {
                $this->addFlash('warning', 'Vous avez déjà rejoint ce combat!');
                return $this->redirectToRoute('combat_show', ['id' => $combat->getId()]);
            }
        }

        $participant = new CombatParticipant();
        $participant->setCombat($combat);
        $participant->setUserId($userId);
        $participant->setStatus('joined');

        $entityManager->persist($participant);
        
        // Update combat status if it becomes full
        if ($combat->getParticipants()->count() + 1 >= $combat->getMaxParticipants()) {
            $combat->setStatus('in_progress');
        }
        
        $entityManager->flush();

        $this->addFlash('success', 'Vous avez rejoint le combat avec succès!');
        return $this->redirectToRoute('combat_show', ['id' => $combat->getId()]);
    }

    #[Route('/{id}/start', name: 'combat_start', methods: ['POST'])]
    public function start(Combat $combat, EntityManagerInterface $entityManager): Response
    {
        $combat->setStatus('in_progress');
        $combat->setStartDate(new \DateTime());
        
        $entityManager->flush();

        $this->addFlash('success', 'Combat démarré!');
        return $this->redirectToRoute('combat_show', ['id' => $combat->getId()]);
    }

    #[Route('/{id}/complete', name: 'combat_complete', methods: ['POST'])]
    public function complete(Combat $combat, EntityManagerInterface $entityManager): Response
    {
        $combat->setStatus('completed');
        $combat->setEndDate(new \DateTime());
        
        $entityManager->flush();

        $this->addFlash('success', 'Combat terminé!');
        return $this->redirectToRoute('combat_show', ['id' => $combat->getId()]);
    }
}