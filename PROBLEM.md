# Problem: Advanced Search & Filter API

## Context

The post search endpoint is supposed to offer powerful filtering, sorting, and pagination — but right now it just dumps all posts as a flat JSON array. No search, no filters, no sorting, no pagination.

## Your Task

Build a proper search endpoint at `GET /api/posts/search` that supports:

1. **Keyword search** (`q` parameter): Match against both `title` and `body` fields using `LIKE`
2. **Filter by status** (`status` parameter): e.g., `?status=published`
3. **Filter by author** (`user_id` parameter): e.g., `?user_id=5`
4. **Filter by date range** (`from` and `to` parameters): Filter by `created_at`
5. **Sorting** (`sort` and `direction` parameters): Sort by `created_at`, `title`, or `updated_at`. Default: `created_at` descending. Reject unknown sort fields.
6. **Pagination**: Use Laravel's `paginate()` with a `per_page` parameter (default 15, max 100)
7. **Soft-deleted posts should be excluded**

## Files You'll Need to Modify

- `app/Http/Controllers/Api/PostSearchController.php`

## Run Tests

```bash
php artisan test --filter=PostSearchFilterTest
```

## Hints

- Use `$query->where('title', 'like', "%{$search}%")` for partial matching
- Whitelist allowed sort fields to prevent SQL injection: `['created_at', 'title', 'updated_at']`
- `$query->paginate($perPage)` returns the pagination metadata Laravel expects
- Use `$request->filled('param')` to check if a query parameter was provided
- Cap per_page with `min((int) $request->input('per_page', 15), 100)`
