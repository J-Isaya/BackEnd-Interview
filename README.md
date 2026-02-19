# Backend Gym

**Practice Real Backend Engineering**

Backend Gym is a Git-based backend practice platform that provides realistic Laravel challenges inside a real codebase. No browser IDE, no algorithm puzzles, no interview SaaS — just real backend engineering work.

## How It Works

1. Clone this repository
2. Pick a challenge from `PROBLEMS.md`
3. Checkout the problem branch
4. Read `PROBLEM.md` on that branch
5. Fix the failing tests
6. Done. You just shipped real backend work.

## Requirements

- PHP 8.2+
- Composer
- SQLite (default) or MySQL
- PHP extensions: `pdo_sqlite`, `mbstring`, `xml`, `curl`

## Getting Started

```bash
git clone https://github.com/your-org/backend-gym.git
cd backend-gym

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

## Solving a Challenge

```bash
# See all available challenges
cat PROBLEMS.md

# Checkout a problem branch
git checkout problem/user-profile-update

# Read the problem description
cat PROBLEM.md

# Run the tests (they will fail)
php artisan test

# Fix the code until all tests pass
# ...

# Verify your solution
php artisan test
```

## Running Tests

```bash
php artisan test
```

On the `main` branch, all tests should pass. On any `problem/*` branch, tests will initially fail — that's the challenge.

## Project Structure

```
backend-gym/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/    # API controllers
│   │   └── Requests/           # Form request validation
│   └── Models/                 # Eloquent models
├── database/
│   ├── factories/              # Model factories for testing
│   └── migrations/             # Database schema
├── routes/
│   └── api.php                 # API route definitions
├── tests/
│   └── Feature/                # Feature tests (the ones you need to fix)
├── PROBLEMS.md                 # List of all available challenges
└── README.md                   # This file
```

## Philosophy

- Every challenge simulates a realistic backend ticket
- You work inside an existing codebase, not from scratch
- Tests are your acceptance criteria
- No hints in the implementation — read the code, understand the architecture

## License

MIT
