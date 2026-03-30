# Job Board REST API — Project 1

## Symfony 8 Certification Project

### Stack
- Symfony 8
- PostgreSQL
- JWT Authentication (lexik/jwt-authentication-bundle)
- Doctrine ORM
- Symfony Serializer
- PHPUnit

### Setup
```bash
composer create-project symfony/skeleton:"8.*" job-board
cd job-board

# Core packages
composer require doctrine/orm doctrine/doctrine-bundle
composer require symfony/serializer symfony/validator
composer require symfony/security-bundle
composer require lexik/jwt-authentication-bundle
composer require symfony/maker-bundle --dev
composer require phpunit/phpunit symfony/test-pack --dev

# Optional but useful
composer require nelmio/cors-bundle
```

### Environment
Copy `.env` to `.env.local` and fill in:
```
DATABASE_URL=postgresql://user:password@127.0.0.1:5432/job_board
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=your_passphrase
```

Generate JWT keys:
```bash
php bin/console lexik:jwt:generate-keypair
```

Create DB:
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### Certification topics covered
- Service Container & Dependency Injection
- Tagged services + Compiler passes
- Service Decoration
- Custom Exceptions
- Serializer (normalizers, groups)
- Validation (constraints, groups)
- JWT Security / Guard authenticator
- Custom Security Voter
- HTTP Cache headers
- Doctrine (relations, lifecycle callbacks)
- Testing (WebTestCase, KernelTestCase)
