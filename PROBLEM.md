# Problem: Implement Cache Invalidation

## Context

The products listing endpoint hits the database on every single request. With thousands of products and high traffic, this is a performance bottleneck. You need to add a caching layer — but beware: stale data is not acceptable.

## Your Task

Add caching to the `ProductController` with proper invalidation:

- Cache the products listing response using `Cache::remember()` with a reasonable TTL
- Use a cache key that incorporates the cursor parameter (e.g., `products:cursor:{cursor_value}`)
- Invalidate (flush) the cache whenever a product is created, updated, or deleted
- The `show` endpoint does NOT need caching

## Files You'll Need to Modify

- `app/Http/Controllers/Api/ProductController.php`

## Run Tests

```bash
php artisan test --filter=ProductCacheTest
```

## Hints

- `Cache::remember($key, $seconds, $callback)` stores and retrieves cached data
- `Cache::flush()` clears all cache entries (simple but effective for this use case)
- The cache key should differentiate between pages: `'products:cursor:' . ($request->query('cursor', 'first'))`
- Remember to import `Illuminate\Support\Facades\Cache`
