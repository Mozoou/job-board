<?php

namespace App\Controller;

use App\Entity\JobOffer;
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

/**
 * CERTIFICATION TOPICS covered here:
 * - Route attributes with requirements and methods
 * - AbstractController helpers (json(), denyAccessUnlessGranted())
 * - #[IsGranted] attribute
 * - #[CurrentUser] attribute
 * - Serializer groups
 * - HTTP Cache headers (Cache-Control, ETag, Last-Modified)
 * - Validation
 */
#[Route('/api/jobs', name: 'job_')]
class JobOfferController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
        private readonly JobOfferRepository $jobOfferRepository,
    ) {}

    /**
     * List all open job offers.
     *
     * CERTIFICATION TOPIC: HTTP Cache headers.
     * The response is cached for 60 seconds publicly.
     * Try adding Vary: Accept-Language when you add multi-language support.
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $jobs = $this->jobOfferRepository->findBy(['status' => 'open']);

        $response = $this->json($jobs, context: ['groups' => ['job:read']]);

        // CERTIFICATION TOPIC: HTTP Cache
        // Public cache: CDN/proxy can cache this response.
        // max-age: how long browsers cache it.
        // s-maxage: how long shared caches (CDN) cache it.
        $response->setPublic();
        $response->setMaxAge(60);
        $response->setSharedMaxAge(300);

        // ETag based on content — allows conditional requests (If-None-Match)
        $response->setEtag(md5($response->getContent()));
        $response->isNotModified($request);

        return $response;
    }

    /**
     * Get a single job offer.
     */
    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, Request $request): JsonResponse
    {
        $job = $this->jobOfferRepository->find($id);

        if (!$job) {
            return $this->json(['error' => 'Job offer not found'], Response::HTTP_NOT_FOUND);
        }

        $response = $this->json($job, context: ['groups' => ['job:read']]);
        $response->setPublic();
        $response->setMaxAge(60);
        $response->setLastModified($job->getUpdatedAt() ?? $job->getCreatedAt());
        $response->isNotModified($request);

        return $response;
    }

    /**
     * Create a new job offer. Only recruiters can do this.
     *
     * CERTIFICATION TOPIC: #[IsGranted] + #[CurrentUser]
     */
    #[Route('', name: 'create', methods: ['POST'])]
    #[IsGranted('ROLE_RECRUITER')]
    public function create(
        Request $request,
        #[CurrentUser] User $currentUser,
    ): JsonResponse {
        // CERTIFICATION TOPIC: Deserializing request body into an entity
        $job = $this->serializer->deserialize(
            $request->getContent(),
            JobOffer::class,
            'json',
            ['groups' => ['job:write']]
        );

        $job->setRecruiter($currentUser);

        // CERTIFICATION TOPIC: Validation
        $errors = $this->validator->validate($job);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $this->em->persist($job);
        $this->em->flush();

        return $this->json($job, Response::HTTP_CREATED, context: ['groups' => ['job:read']]);
    }

    /**
     * Update a job offer. Only the recruiter who posted it can update it.
     *
     * CERTIFICATION TOPIC: Custom voter — JobOwnerVoter checks ownership.
     */
    #[Route('/{id}', name: 'update', requirements: ['id' => '\d+'], methods: ['PUT', 'PATCH'])]
    #[IsGranted('ROLE_RECRUITER')]
    public function update(int $id, Request $request): JsonResponse
    {
        $job = $this->jobOfferRepository->find($id);

        if (!$job) {
            return $this->json(['error' => 'Job offer not found'], Response::HTTP_NOT_FOUND);
        }

        // CERTIFICATION TOPIC: Voter
        // 'JOB_EDIT' is a custom attribute checked by JobOwnerVoter.
        $this->denyAccessUnlessGranted('JOB_EDIT', $job);

        $this->serializer->deserialize(
            $request->getContent(),
            JobOffer::class,
            'json',
            ['groups' => ['job:write'], 'object_to_populate' => $job]
        );

        $errors = $this->validator->validate($job);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $this->em->flush();

        return $this->json($job, context: ['groups' => ['job:read']]);
    }

    /**
     * Delete a job offer.
     */
    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_RECRUITER')]
    public function delete(int $id): JsonResponse
    {
        $job = $this->jobOfferRepository->find($id);

        if (!$job) {
            return $this->json(['error' => 'Job offer not found'], Response::HTTP_NOT_FOUND);
        }

        $this->denyAccessUnlessGranted('JOB_EDIT', $job);

        $this->em->remove($job);
        $this->em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
