<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/auth', name: 'auth_')]
class AuthController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserPasswordHasherInterface $hasher,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
    ) {}

    /**
     * Register a new user.
     * POST /api/auth/register
     *
     * Body: { "email": "...", "password": "...", "firstName": "...", "lastName": "...", "role": "ROLE_CANDIDATE" }
     */
    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $user = $this->serializer->deserialize(
            $request->getContent(),
            User::class,
            'json',
            ['groups' => ['user:write']]
        );

        // Validate with the 'user:create' group (enforces password is present)
        $errors = $this->validator->validate($user, null, ['Default', 'user:create']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Hash the plain password
        $hashed = $this->hasher->hashPassword($user, $user->getPlainPassword());
        $user->setPassword($hashed);
        $user->eraseCredentials();

        $this->em->persist($user);
        $this->em->flush();

        return $this->json($user, Response::HTTP_CREATED, context: ['groups' => ['user:read']]);
    }

    /**
     * Login is handled automatically by Symfony's json_login + LexikJWT.
     * This route exists only as a placeholder so the firewall pattern matches.
     * POST /api/auth/login  →  returns { "token": "..." }
     */
    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(): never
    {
        // This method is never called — the firewall intercepts /api/auth/login.
        throw new \LogicException('This should never be reached. Check your firewall config.');
    }
}
