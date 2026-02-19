# Backend Gym

**Practice Real Backend Engineering**

Backend Gym is a Git-based backend practice platform that provides realistic Laravel challenges inside a real codebase. No browser IDE, no algorithm puzzles, no interview SaaS — just real backend engineering work.

## How It Works

1. Clone this repository
2. Run `php artisan gym:check` to verify your environment
3. Run `php artisan gym:status` to see all challenges
4. Checkout a problem branch
5. Read `PROBLEM.md` on that branch
6. Fix the failing tests
7. Stuck? Check the solution branch
8. Done. You just shipped real backend work.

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

# Verify everything is ready
php artisan gym:check

# See available challenges
php artisan gym:status
```

## Solving a Challenge

```bash
# See all available challenges with progress
php artisan gym:status

# Checkout a problem branch
git checkout problem/user-profile-update

# Read the problem description
cat PROBLEM.md

# Run the tests (they will fail)
php artisan test --filter=UserProfileTest

# Fix the code until all tests pass
# ...

# Verify your solution
php artisan test --filter=UserProfileTest

# Compare with the reference solution
git diff problem/user-profile-update..solution/user-profile-update
```

## Available Challenges

| # | Challenge | Difficulty | Time | Skills |
|---|-----------|-----------|------|--------|
| 1 | Update User Profile API | Easy | 30–45 min | Validation, Form Requests, JSON Responses |
| 2 | Add Login Rate Limiting | Easy–Medium | 30–45 min | Rate Limiting, Security, Auth |
| 3 | Fix N+1 Query in Orders | Medium | 45–60 min | Eager Loading, Eloquent, Performance |
| 4 | Implement Soft Deletes | Medium | 45–60 min | SoftDeletes, Restore, Query Scoping |
| 5 | Secure File Upload | Medium | 45–60 min | File Validation, Storage, Security |
| 6 | Cursor Pagination | Hard | 60–90 min | Cursor Pagination, API Design, Query Optimization |
| 7 | Fix Stock Race Condition | Hard | 60–90 min | DB Transactions, Locking, Concurrency |
| 8 | Cache Invalidation | Hard | 60–90 min | Caching, Cache Invalidation, Performance |
| 9 | Polymorphic Comments | Hard | 60–90 min | Polymorphic Relations, Nested Resources, API Design |
| 10 | Role-Based Access Control | Hard | 60–90 min | Authorization, Middleware, Policies |
| 11 | Advanced Search & Filter | Hard | 60–90 min | Query Scopes, Dynamic Filters, Sorting |
| 12 | Idempotent Order Creation | Hard | 60–90 min | Idempotency, API Design, Distributed Systems |

See `PROBLEMS.md` for full descriptions.

## Running Tests

```bash
# All tests (should pass on main)
php artisan test

# Specific challenge
php artisan test --filter=UserProfileTest
```

On the `main` branch, all tests pass. On any `problem/*` branch, tests will initially fail — that's the challenge.

## Solution Branches

Every challenge has a matching `solution/*` branch. If you get stuck:

```bash
# See what the solution changed
git diff problem/user-profile-update..solution/user-profile-update

# Or checkout the full solution
git checkout solution/user-profile-update
```

## CLI Tools

```bash
# Check your environment is ready
php artisan gym:check

# View challenges and progress
php artisan gym:status
```

## Project Structure

```
backend-gym/
├── app/
│   ├── Console/Commands/         # gym:check, gym:status
│   ├── Http/
│   │   ├── Controllers/Api/      # API controllers
│   │   ├── Middleware/            # Admin/Editor middleware
│   │   └── Requests/             # Form request validation
│   ├── Models/                   # Eloquent models
│   └── Policies/                 # Authorization policies
├── database/
│   ├── factories/                # Model factories for testing
│   └── migrations/               # Database schema
├── routes/
│   └── api.php                   # API route definitions
├── tests/
│   └── Feature/                  # Feature tests (12 test files)
├── PROBLEMS.md                   # Full list of all challenges
└── README.md                     # This file
```

## Philosophy

- Every challenge simulates a realistic backend ticket
- You work inside an existing codebase, not from scratch
- Tests are your acceptance criteria
- Solution branches exist for learning, not shortcuts
- No hints in the implementation — read the code, understand the architecture

## License

MIT
