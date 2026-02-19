# Problem: Role-Based Access Control

## Context

The API has no concept of user roles — everyone can do everything. Any authenticated user can create posts, delete other people's posts, and access admin routes. This is a security nightmare.

## Your Task

Implement role-based access control:

1. **User roles**: The `users` table already has a `role` column (default: `'user'`). Valid roles are `user`, `editor`, and `admin`.
2. **Post creation**: Only users with role `editor` or `admin` should be able to create posts. Return 403 for regular users.
3. **Post deletion**: Users can only delete their own posts. Admins can delete any post. Return 403 for unauthorized deletions.
4. **Admin routes**: The `/api/admin/*` routes should be protected by the `admin` middleware alias. Only users with role `admin` can access them.
5. **Admin features**: The admin listing should include soft-deleted posts (use `withTrashed()`). Admin delete should `forceDelete()`. The feature toggle should change status between `published` and `featured`.

## Files You'll Need to Modify

- `app/Http/Controllers/Api/PostController.php` — Add role checks to `store` and `destroy`
- `app/Http/Controllers/Api/AdminPostController.php` — Fix `index` to use `withTrashed()`, fix `destroy` to use `forceDelete()`
- `app/Http/Middleware/EnsureUserIsAdmin.php` — Implement the admin check
- `bootstrap/app.php` — Register the `admin` middleware alias
- `routes/api.php` — Apply the `admin` middleware to admin routes

## Run Tests

```bash
php artisan test --filter=RBACTest
```

## Hints

- Use `$request->user()->isAdmin()` and `$request->user()->isEditor()` (already defined on the User model)
- Register middleware aliases in `bootstrap/app.php` using `$middleware->alias([...])`
- Apply middleware to route groups: `Route::middleware('admin')->group(...)`
- `Post::with('user')->withTrashed()->latest()->get()` includes soft-deleted posts
