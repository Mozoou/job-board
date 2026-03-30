<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * CERTIFICATION TOPIC: WebTestCase functional tests.
 *
 * WebTestCase boots the full Symfony kernel and lets you make
 * HTTP requests without a real server. It's the main tool for
 * testing controllers, routes, authentication, and responses.
 *
 * Read: https://symfony.com/doc/current/testing.html
 *
 * Run tests: php bin/phpunit
 */
class JobOfferControllerTest extends WebTestCase
{
    /**
     * Test that unauthenticated requests to the API are rejected.
     */
    public function testListRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/jobs');

        $this->assertResponseStatusCodeSame(401);
    }

    /**
     * TODO: Add a test that:
     * 1. Registers a recruiter
     * 2. Logs in to get a JWT token
     * 3. Creates a job offer
     * 4. Asserts the response is 201 with the correct JSON structure
     *
     * This will force you to learn how to pass JWT tokens in test requests.
     */
    public function testRecruiterCanCreateJobOffer(): void
    {
        $this->markTestIncomplete('Implement this after setting up JWT in tests.');
    }

    /**
     * TODO: Test that a candidate cannot create a job offer (403).
     */
    public function testCandidateCannotCreateJobOffer(): void
    {
        $this->markTestIncomplete('Implement this after setting up JWT in tests.');
    }

    /**
     * TODO: Test the HTTP Cache headers on GET /api/jobs.
     * Assert that Cache-Control contains "public" and "max-age=60".
     */
    public function testJobListHasCacheHeaders(): void
    {
        $this->markTestIncomplete('Implement this after adding authentication to tests.');
    }
}
