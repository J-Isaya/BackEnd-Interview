# Problem: Fix Stock Race Condition

## Context

The inventory purchase endpoint has a critical bug: it checks and decrements stock without any database transaction or locking. This means:

1. **Race condition** — Two users buying the last item simultaneously can both succeed, driving stock negative
2. **Partial failure** — If the second item in a multi-item purchase fails the stock check, the first item's stock is already decremented and never rolled back

## Your Task

Fix the `InventoryController@purchase` method to use proper database transactions and locking:

- Wrap the entire purchase in a `DB::transaction()`
- Use `lockForUpdate()` when reading product stock to prevent concurrent reads
- If any item fails the stock check, the entire transaction should roll back (no partial decrements)
- Throw a `\RuntimeException` for insufficient stock so the transaction auto-rolls back

## Files You'll Need to Modify

- `app/Http/Controllers/Api/InventoryController.php`

## Run Tests

```bash
php artisan test --filter=StockManagementTest
```

## Hints

- `DB::transaction()` auto-rolls back on exceptions
- `Product::lockForUpdate()->find($id)` acquires a row-level lock
- The `try/catch` block should catch `\RuntimeException` and return a 409 response
