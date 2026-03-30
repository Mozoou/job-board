<?php

namespace App\Security\Voter;

use App\Entity\JobOffer;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * CERTIFICATION TOPIC: Custom Security Voter.
 *
 * A Voter answers the question: "Can this user do THIS_ACTION on THAT_SUBJECT?"
 *
 * HOW IT WORKS:
 * 1. When you call $this->denyAccessUnlessGranted('JOB_EDIT', $job),
 *    Symfony loops through all registered voters.
 * 2. Each voter's supports() method is called — if it returns false, Symfony skips it.
 * 3. If supports() returns true, voteOnAttribute() is called.
 * 4. The voter returns ACCESS_GRANTED or ACCESS_DENIED.
 *
 * This voter is auto-registered because it extends Voter and autoconfigure: true.
 *
 * Read: https://symfony.com/doc/current/security/voters.html
 */
class JobOwnerVoter extends Voter
{
    // The action strings this voter handles
    public const JOB_EDIT   = 'JOB_EDIT';
    public const JOB_DELETE = 'JOB_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        // This voter only handles JOB_EDIT and JOB_DELETE on JobOffer objects
        return in_array($attribute, [self::JOB_EDIT, self::JOB_DELETE])
            && $subject instanceof JobOffer;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        // Must be logged in
        if (!$user instanceof User) {
            return false;
        }

        /** @var JobOffer $jobOffer */
        $jobOffer = $subject;

        // Only the recruiter who created the job can edit/delete it
        return $jobOffer->getRecruiter()?->getId() === $user->getId();
    }
}
