# Problem: Add Login Rate Limiting

## Context

Your team's authentication system has a critical security vulnerability: the login endpoint has no protection against brute-force attacks. An attacker can try unlimited password combinations without any throttling.

## Your Task

Modify the `AuthController@login` method to implement rate limiting:

1. Track failed login attempts by IP address
2. After **5 failed attempts**, block further login attempts for **60 seconds**
3. Return a `429` status code when rate limited
4. Include a validation error message: `"Too many login attempts. Please try again in {seconds} seconds."`
5. **Clear the rate limiter** on successful login (so the counter resets)
6. Use the key format `login:{ip}` for the rate limiter

## Files You'll Need to Modify

- `app/Http/Controllers/Api/AuthController.php`

## Run Tests

```bash
php artisan test --filter=LoginRateLimitTest
```

## Hints

- Look at Laravel's `RateLimiter` facade (`Illuminate\Support\Facades\RateLimiter`)
- Key methods: `tooManyAttempts()`, `hit()`, `clear()`, `availableIn()`
- The `$request->ip()` method gives you the client's IP address
- You can throw a `ValidationException` with a custom status code using `->status(429)`
