# Problem: Update User Profile API

## Context

You've joined a team that has a partially built user profile API. The endpoint exists but has several issues:

1. **No validation** — The `UpdateProfileRequest` has empty rules. Users can submit anything.
2. **Wrong response structure** — The API returns a flat `user` key instead of the expected `data` wrapper with specific fields.
3. **Missing response message** — The update endpoint should return a `message` field confirming success.

## Your Task

Fix the `UpdateProfileRequest` and `UserProfileController` so that:

- The `name` field is validated: optional, string, max 255 characters
- The `email` field is validated: optional, string, email, max 255, unique (but the user can keep their own email)
- The `bio` field is validated: optional, nullable, string, max 500 characters
- The `avatar` field is validated: optional, nullable, url, max 255 characters
- The `show` endpoint returns `{ "data": { "id", "name", "email", "bio", "avatar", "created_at", "updated_at" } }`
- The `update` endpoint returns `{ "message": "Profile updated successfully", "data": { ... } }`
- Only validated fields are used to update the model (not raw request data)

## Files You'll Need to Modify

- `app/Http/Requests/UpdateProfileRequest.php`
- `app/Http/Controllers/Api/UserProfileController.php`

## Run Tests

```bash
php artisan test --filter=UserProfileTest
```

## Hints

- Look at Laravel's `Rule::unique()` for the email uniqueness constraint
- Use `$request->validated()` instead of `$request->all()`
- The `sometimes` validation rule makes a field optional
