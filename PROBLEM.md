# Problem: Fix N+1 Query in Orders Endpoint

## Context

The orders API endpoint is causing performance issues in production. When listing orders, the page loads slowly because the database is being hit with an excessive number of queries. This is a classic N+1 query problem.

The current implementation loads orders without any relationship data, causing the frontend to show incomplete information and triggering lazy-loaded queries for each order's user, items, and products.

## Your Task

Fix the `OrderController` to:

1. **Eager load relationships** on the `index` endpoint: load `user`, `items`, and each item's `product`
2. **Eager load relationships** on the `show` endpoint: load `user`, `items`, and each item's `product`
3. Keep the total number of database queries **under 10** for the index endpoint (even with 5 orders and 3 products each)

## Files You'll Need to Modify

- `app/Http/Controllers/Api/OrderController.php`

## Run Tests

```bash
php artisan test --filter=OrderNPlusOneTest
```

## Hints

- Eloquent's `with()` method accepts nested relationships using dot notation: `with(['items.product'])`
- The `load()` method can be used on an already-retrieved model
- Think about what relationships need to be available in the JSON response
- The tests use `DB::listen()` to count actual queries executed
