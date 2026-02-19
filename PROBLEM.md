# Problem: Idempotent Order Creation

## Context

The order creation endpoint creates a new order every time it's called — even if the client accidentally sends the same request twice. In production, network retries, double-clicks, and mobile reconnections mean duplicate orders happen constantly. Customers get charged twice, inventory is double-decremented, and your support team is drowning in refund requests.

## Your Task

Implement idempotency key support for order creation:

1. Check for an `Idempotency-Key` header on the request
2. If present, look up whether an order with that `idempotency_key` already exists
3. If it exists, return the existing order with a 200 status and `"Order already exists"` message
4. If it doesn't exist, create the order normally and store the `idempotency_key`
5. If no `Idempotency-Key` header is sent, create the order normally (no idempotency check)

## Files You'll Need to Modify

- `app/Http/Controllers/Api/OrderController.php`

## Run Tests

```bash
php artisan test --filter=IdempotentOrderTest
```

## Hints

- Use `$request->header('Idempotency-Key')` to read the header
- The `orders` table already has an `idempotency_key` column (nullable, unique)
- Check for existing orders: `Order::where('idempotency_key', $key)->first()`
- Return 200 (not 201) when returning an existing order
- Store the key when creating: include `'idempotency_key' => $idempotencyKey` in `Order::create()`
