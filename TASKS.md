# Project 1 — Job Board API · Your Task List

Work through these in order. Each task links to the cert topic it covers.

---

## Phase 1 — Setup (do this first, today)

- [ ] Run `composer create-project symfony/skeleton:"8.*" job-board`
- [ ] Copy all scaffold files into the project
- [ ] Install dependencies (see README.md)
- [ ] Configure `.env.local` with your DB credentials
- [ ] Generate JWT keys: `php bin/console lexik:jwt:generate-keypair`
- [ ] Create the database: `php bin/console doctrine:database:create`
- [ ] Generate migrations: `php bin/console make:migration`
- [ ] Run migrations: `php bin/console doctrine:migrations:migrate`
- [ ] Start the server: `symfony server:start`

---

## Phase 2 — Make it work (core features)

### Auth
- [ ] POST `/api/auth/register` — register a recruiter
- [ ] POST `/api/auth/login` — get a JWT token
- [ ] Use the token in Postman / HTTPie to hit the other endpoints

### Jobs
- [ ] POST `/api/jobs` — create a job offer as a recruiter
- [ ] GET `/api/jobs` — list all open jobs (no auth? add public access rule)
- [ ] GET `/api/jobs/{id}` — get one job
- [ ] PUT `/api/jobs/{id}` — update your own job (tests the JobOwnerVoter)
- [ ] DELETE `/api/jobs/{id}` — delete your job

### Applications
- [ ] Register a candidate user
- [ ] POST `/api/applications` — apply to a job as a candidate
- [ ] GET `/api/applications` — list your applications
- [ ] GET `/api/applications/{id}/score-breakdown` — see MatchingService in action

---

## Phase 3 — DI deep dive (the cert topics)

- [ ] Add a `$skills` array field to the `User` entity
- [ ] Implement real skill matching in `TechnicalSkillScorer`
- [ ] Add a 3rd scorer: `ExperienceScorer` (based on a $yearsExperience field)
  → Creating this forces you to understand the tagged service auto-registration
- [ ] Run `php bin/console debug:container MatchingService` and verify all 3 scorers are injected
- [ ] Run `php bin/console debug:container --tag=app.skill_scorer` to see all tagged services

---

## Phase 4 — Service Decoration (advanced DI)

- [ ] Create `CachedMatchingService` that decorates `MatchingService`
  → Wraps computeScore() with a cache layer using `cache.app`
- [ ] Uncomment the decoration config in `services.yaml`
- [ ] Verify via `debug:container` that the decorator is in use

---

## Phase 5 — HTTP Cache

- [ ] Test the Cache-Control headers with: `curl -I http://localhost:8000/api/jobs`
- [ ] Add `Vary: Authorization` to understand why you should NOT cache authenticated responses
- [ ] Try an ETag conditional request: `curl -H "If-None-Match: <etag>" /api/jobs`
  → Should return 304 Not Modified

---

## Phase 6 — Tests

- [ ] Run the existing test: `php bin/phpunit tests/Matching/MatchingServiceTest.php`
- [ ] Implement the TODO tests in `JobOfferControllerTest.php`
- [ ] Write a test that verifies the JobOwnerVoter blocks other recruiters
- [ ] Write a test for the duplicate application check (409 Conflict)

---

## Cert topics to read when you hit them

| When you implement... | Read this doc page |
|---|---|
| TaggedIterator in MatchingService | symfony.com/doc → Service Tags |
| JobOwnerVoter | symfony.com/doc → Security Voters |
| Cache-Control headers | symfony.com/doc → HTTP Cache |
| WebTestCase tests | symfony.com/doc → Testing |
| Service decoration | symfony.com/doc → Service Decoration |
| Serializer groups | symfony.com/doc → Serializer Component |
