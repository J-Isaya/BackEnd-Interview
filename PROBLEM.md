# Problem: Implement Cursor Pagination

## Context

The products listing endpoint returns ALL products in a single response — no pagination whatsoever. For small datasets this works, but in production with thousands of products, this will crush your server and your client's browser.

## Your Task

Refactor the `ProductController@index` to use cursor-based pagination:

- Use Laravel's `cursorPaginate()` instead of `get()` or `all()`
- Return 10 items per page
- The response must include `next_cursor` and `prev_cursor` for client navigation
- Products should be ordered by `id`

## Files You'll Need to Modify

- `app/Http/Controllers/Api/ProductController.php`

## Run Tests

```bash
php artisan test --filter=CursorPaginationTest
```

## Hints

- Look at Laravel's `cursorPaginate()` method
- The cursor paginator automatically adds pagination metadata to the JSON response
- Cache integration is NOT required for this challenge — focus on pagination only
