<?php

namespace App\Controller;

use App\Entity\Application;
use App\Entity\JobOffer;
use App\Matching\MatchingService;
use App\Repository\ApplicationRepository;
use App\Repository\JobOfferRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Entity\User;

#[Route('/api/applications', name: 'application_')]
class ApplicationController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
        private readonly ApplicationRepository $applicationRepository,
        private readonly JobOfferRepository $jobOfferRepository,
        private readonly MatchingService $matchingService,
    ) {}

    /**
     * Apply to a job offer.
     * Only candidates can apply.
     *
     * This is where MatchingService is called — the score is computed
     * automatically when an application is submitted.
     */
    #[Route('', name: 'create', methods: ['POST'])]
    #[IsGranted('ROLE_CANDIDATE')]
    public function apply(
        Request $request,
        #[CurrentUser] User $currentUser,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['jobOfferId'])) {
            return $this->json(['error' => 'jobOfferId is required'], Response::HTTP_BAD_REQUEST);
        }

        $job = $this->jobOfferRepository->find($data['jobOfferId']);

        if (!$job || $job->getStatus() !== 'open') {
            return $this->json(['error' => 'Job offer not found or closed'], Response::HTTP_NOT_FOUND);
        }

        // Check for duplicate application
        $existing = $this->applicationRepository->findOneBy([
            'candidate' => $currentUser,
            'jobOffer'  => $job,
        ]);

        if ($existing) {
            return $this->json(['error' => 'You already applied to this job'], Response::HTTP_CONFLICT);
        }

        $application = new Application();
        $application->setCandidate($currentUser);
        $application->setJobOffer($job);
        $application->setCoverLetter($data['coverLetter'] ?? null);

        // CERTIFICATION TOPIC: MatchingService with tagged scorers
        // This single call runs ALL registered SkillScorerInterface implementations
        // and stores the average score on the application.
        $this->matchingService->applyScore($application);

        $errors = $this->validator->validate($application);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $this->em->persist($application);
        $this->em->flush();

        return $this->json($application, Response::HTTP_CREATED, context: ['groups' => ['application:read']]);
    }

    /**
     * List all applications for the current user.
     * - Candidates see their own applications.
     * - Recruiters see applications for their job offers.
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[CurrentUser] User $currentUser): JsonResponse
    {
        if (in_array('ROLE_RECRUITER', $currentUser->getRoles())) {
            $applications = $this->applicationRepository->findByRecruiter($currentUser);
        } else {
            $applications = $this->applicationRepository->findBy(['candidate' => $currentUser]);
        }

        return $this->json($applications, context: ['groups' => ['application:read']]);
    }

    /**
     * Get score breakdown for an application (for debugging/learning).
     * Shows the score from each individual SkillScorer.
     */
    #[Route('/{id}/score-breakdown', name: 'score_breakdown', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_RECRUITER')]
    public function scoreBreakdown(int $id): JsonResponse
    {
        $application = $this->applicationRepository->find($id);

        if (!$application) {
            return $this->json(['error' => 'Application not found'], Response::HTTP_NOT_FOUND);
        }

        $breakdown = $this->matchingService->getScoreBreakdown(
            $application->getCandidate(),
            $application->getJobOffer()
        );

        return $this->json([
            'applicationId' => $application->getId(),
            'totalScore'    => $application->getMatchingScore(),
            'breakdown'     => $breakdown,
        ]);
    }

    /**
     * Update application status (recruiter only).
     */
    #[Route('/{id}/status', name: 'update_status', requirements: ['id' => '\d+'], methods: ['PATCH'])]
    #[IsGranted('ROLE_RECRUITER')]
    public function updateStatus(int $id, Request $request): JsonResponse
    {
        $application = $this->applicationRepository->find($id);

        if (!$application) {
            return $this->json(['error' => 'Application not found'], Response::HTTP_NOT_FOUND);
        }

        $data   = json_decode($request->getContent(), true);
        $status = $data['status'] ?? null;

        if (!in_array($status, ['pending', 'reviewed', 'accepted', 'rejected'])) {
            return $this->json(['error' => 'Invalid status'], Response::HTTP_BAD_REQUEST);
        }

        $application->setStatus($status);
        $this->em->flush();

        return $this->json($application, context: ['groups' => ['application:read']]);
    }
}
