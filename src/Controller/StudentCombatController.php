<?php

namespace App\Controller;

use App\Entity\Combat;
use App\Entity\CombatParticipant;
use App\Entity\CombatSubmission;
use App\Repository\CombatRepository;
use App\Repository\CombatParticipantRepository;
use App\Repository\CombatSubmissionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/combats')]
class StudentCombatController extends AbstractController
{
    /**
     * Display all available combats for students to browse and join
     */
    #[Route('/', name: 'student_combat_list', methods: ['GET'])]
    public function list(CombatRepository $combatRepository): Response
    {
        // Get all active combats (pending and in_progress)
        $activeCombats = $combatRepository->findByStatus('pending');
        $inProgressCombats = $combatRepository->findByStatus('in_progress');
        $completedCombats = $combatRepository->findByStatus('completed');

        return $this->render('student_combat/list.html.twig', [
            'activeCombats' => $activeCombats,
            'inProgressCombats' => $inProgressCombats,
            'completedCombats' => $completedCombats,
        ]);
    }

    /**
     * View a specific combat details
     */
    #[Route('/{id}', name: 'student_combat_view', methods: ['GET'])]
    public function view(
        Combat $combat,
        CombatParticipantRepository $participantRepository
    ): Response {
        // TODO: Get actual logged-in user ID
        $currentUserId = 1; // Hardcoded for now
        
        // Check if current user is already a participant
        $userParticipant = $participantRepository->findOneByCombatAndUser(
            $combat->getId(),
            $currentUserId
        );

        return $this->render('student_combat/view.html.twig', [
            'combat' => $combat,
            'userParticipant' => $userParticipant,
            'isParticipant' => $userParticipant !== null,
        ]);
    }

    /**
     * Join a combat
     */
    #[Route('/{id}/join', name: 'student_combat_join', methods: ['POST'])]
    public function join(
        Combat $combat,
        EntityManagerInterface $entityManager,
        CombatParticipantRepository $participantRepository
    ): Response {
        // TODO: Get actual logged-in user ID
        $currentUserId = 1;

        // Check if combat is still open for joining
        if ($combat->getStatus() !== 'pending') {
            $this->addFlash('error', 'Ce combat n\'accepte plus de nouveaux participants.');
            return $this->redirectToRoute('student_combat_view', ['id' => $combat->getId()]);
        }

        // Check if combat is full
        if ($combat->getParticipants()->count() >= $combat->getMaxParticipants()) {
            $this->addFlash('error', 'Ce combat est complet!');
            return $this->redirectToRoute('student_combat_view', ['id' => $combat->getId()]);
        }

        // Check if user already joined
        $existing = $participantRepository->findOneByCombatAndUser(
            $combat->getId(),
            $currentUserId
        );

        if ($existing) {
            $this->addFlash('warning', 'Vous avez déjà rejoint ce combat!');
            return $this->redirectToRoute('student_combat_view', ['id' => $combat->getId()]);
        }

        // Create participant
        $participant = new CombatParticipant();
        $participant->setCombat($combat);
        $participant->setUserId($currentUserId);
        $participant->setStatus('joined');

        $entityManager->persist($participant);
        $entityManager->flush();

        $this->addFlash('success', 'Vous avez rejoint le combat avec succès!');
        return $this->redirectToRoute('student_combat_arena', ['id' => $combat->getId()]);
    }

    /**
     * Combat arena - where students submit their code
     */
    #[Route('/{id}/arena', name: 'student_combat_arena', methods: ['GET', 'POST'])]
    public function arena(
        Combat $combat,
        Request $request,
        EntityManagerInterface $entityManager,
        CombatParticipantRepository $participantRepository,
        CombatSubmissionRepository $submissionRepository
    ): Response {
        // TODO: Get actual logged-in user ID
        $currentUserId = 1;

        // Check if user is a participant
        $participant = $participantRepository->findOneByCombatAndUser(
            $combat->getId(),
            $currentUserId
        );

        if (!$participant) {
            $this->addFlash('error', 'Vous devez d\'abord rejoindre ce combat!');
            return $this->redirectToRoute('student_combat_view', ['id' => $combat->getId()]);
        }

        // Get user's previous submissions
        $submissions = $submissionRepository->findAllByParticipant($participant->getId());

        // Handle code submission
        if ($request->isMethod('POST')) {
            $code = $request->request->get('code');
            $fileName = $request->request->get('fileName');

            if (empty($code)) {
                $this->addFlash('error', 'Le code ne peut pas être vide!');
            } else {
                // Mark all previous submissions as not latest
                foreach ($submissions as $oldSubmission) {
                    $oldSubmission->setIsLatest(false);
                }

                // Create new submission
                $submission = new CombatSubmission();
                $submission->setParticipant($participant);
                $submission->setCode($code);
                $submission->setFileName($fileName ?: 'main.' . $this->getFileExtension($combat->getLanguage()));
                $submission->setIsLatest(true);

                $entityManager->persist($submission);

                // Update participant status
                $participant->setStatus('submitted');

                $entityManager->flush();

                $this->addFlash('success', 'Code soumis avec succès!');
                return $this->redirectToRoute('student_combat_arena', ['id' => $combat->getId()]);
            }
        }

        return $this->render('student_combat/arena.html.twig', [
            'combat' => $combat,
            'participant' => $participant,
            'submissions' => $submissions,
        ]);
    }

    /**
     * View my combats (all combats the user has joined)
     */
    #[Route('/my/list', name: 'student_my_combats', methods: ['GET'])]
    public function myCombats(CombatParticipantRepository $participantRepository): Response
    {
        // TODO: Get actual logged-in user ID
        $currentUserId = 1;

        $myParticipations = $participantRepository->findByUserId($currentUserId);

        return $this->render('student_combat/my_combats.html.twig', [
            'participations' => $myParticipations,
        ]);
    }

    /**
     * Leaderboard for a specific combat
     */
    #[Route('/{id}/leaderboard', name: 'student_combat_leaderboard', methods: ['GET'])]
    public function leaderboard(Combat $combat): Response
    {
        // Get all participants sorted by score
        $participants = $combat->getParticipants()->toArray();
        
        usort($participants, function($a, $b) {
            $scoreA = $a->getScore() ?? 0;
            $scoreB = $b->getScore() ?? 0;
            return $scoreB <=> $scoreA; // Descending order
        });

        return $this->render('student_combat/leaderboard.html.twig', [
            'combat' => $combat,
            'participants' => $participants,
        ]);
    }

    /**
     * Helper function to get file extension based on language
     */
    private function getFileExtension(string $language): string
    {
        return match ($language) {
            'C++' => 'cpp',
            'Java' => 'java',
            'Python' => 'py',
            'JavaScript' => 'js',
            'C#' => 'cs',
            'PHP' => 'php',
            'Ruby' => 'rb',
            'Go' => 'go',
            'Rust' => 'rs',
            default => 'txt',
        };
    }
}