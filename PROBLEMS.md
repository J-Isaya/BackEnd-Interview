# Available Challenges

## Easy

### 1. Update User Profile API
**Branch:** `problem/user-profile-update`
**Difficulty:** Easy
**Time:** 30–45 minutes
**Skills:** `Validation` · `Form Requests` · `JSON Responses`

The user profile update endpoint is missing proper validation and returns an incorrect response structure. Fix the `UpdateProfileRequest` and `UserProfileController` so that all profile tests pass.

```bash
git checkout problem/user-profile-update
php artisan test --filter=UserProfileTest
```

---

## Easy–Medium

### 2. Add Login Rate Limiting
**Branch:** `problem/add-rate-limiter`
**Difficulty:** Easy–Medium
**Time:** 30–45 minutes
**Skills:** `Rate Limiting` · `Security` · `Authentication`

The login endpoint has no protection against brute-force attacks. Implement rate limiting in the `AuthController` so that after 5 failed attempts, the user is temporarily locked out.

```bash
git checkout problem/add-rate-limiter
php artisan test --filter=LoginRateLimitTest
```

---

## Medium

### 3. Fix N+1 Query in Orders Endpoint
**Branch:** `problem/fix-n-plus-one`
**Difficulty:** Medium
**Time:** 45–60 minutes
**Skills:** `Eager Loading` · `Eloquent Relationships` · `Performance`

The orders API endpoint loads related data inefficiently, causing N+1 query issues. Fix the `OrderController` to use eager loading. The tests verify that the query count stays within acceptable limits.

```bash
git checkout problem/fix-n-plus-one
php artisan test --filter=OrderNPlusOneTest
```

---

### 4. Implement Soft Deletes + Restore
**Branch:** `problem/implement-soft-deletes`
**Difficulty:** Medium
**Time:** 45–60 minutes
**Skills:** `SoftDeletes` · `Restore Endpoint` · `Query Scoping`

The posts feature needs soft delete support. Deleted posts should not appear in listings, and there should be a way to restore them. Implement the `SoftDeletes` trait, restore endpoint, and trashed listing.

```bash
git checkout problem/implement-soft-deletes
php artisan test --filter=SoftDeletePostTest
```

---

### 5. Secure File Upload Endpoint
**Branch:** `problem/secure-file-upload`
**Difficulty:** Medium
**Time:** 45–60 minutes
**Skills:** `File Validation` · `Storage` · `Security`

The file upload endpoint accepts any file type with no size limits — a security disaster. Add proper validation to restrict file types, enforce size limits, and store files in the correct directory.

```bash
git checkout problem/secure-file-upload
php artisan test --filter=FileUploadTest
```

---

## Hard

### 6. Implement Cursor Pagination
**Branch:** `problem/cursor-pagination`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `Cursor Pagination` · `API Design` · `Query Optimization`

The products endpoint returns all records at once with no pagination. Implement cursor-based pagination so that clients can efficiently page through large datasets. The response must include `next_cursor` and `prev_cursor` for navigation.

```bash
git checkout problem/cursor-pagination
php artisan test --filter=CursorPaginationTest
```

---

### 7. Fix Stock Race Condition
**Branch:** `problem/stock-race-condition`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `DB Transactions` · `Pessimistic Locking` · `Concurrency`

The inventory purchase endpoint checks stock and decrements it in separate steps without any locking — a classic race condition. When two users buy the last item simultaneously, both succeed and stock goes negative. Use database transactions with pessimistic locking to prevent overselling.

```bash
git checkout problem/stock-race-condition
php artisan test --filter=StockManagementTest
```

---

### 8. Implement Cache Invalidation
**Branch:** `problem/cache-invalidation`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `Caching` · `Cache Invalidation` · `Performance`

The products listing endpoint hits the database on every request. Add a caching layer that stores results and properly invalidates the cache whenever products are created, updated, or deleted. Stale data is not acceptable.

```bash
git checkout problem/cache-invalidation
php artisan test --filter=ProductCacheTest
```

---

### 9. Build Polymorphic Comments
**Branch:** `problem/polymorphic-comments`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `Polymorphic Relations` · `Nested Resources` · `API Design`

Build a comments system that works on both posts and products using Laravel's polymorphic relationships. The same Comment model should be attachable to different parent types via `morphMany`/`morphTo`. Comments from posts must not leak into product comments and vice versa.

```bash
git checkout problem/polymorphic-comments
php artisan test --filter=PolymorphicCommentTest
```

---

### 10. Role-Based Access Control
**Branch:** `problem/rbac-policies`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `Authorization` · `Middleware` · `Policies` · `Roles`

The API has no concept of user roles — everyone can do everything. Add role-based access control: admins can manage all content and access admin routes, editors can create posts, and regular users can only read. Implement middleware for admin routes and authorization checks on post creation/deletion.

```bash
git checkout problem/rbac-policies
php artisan test --filter=RBACTest
```

---

### 11. Advanced Search & Filter API
**Branch:** `problem/advanced-search`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `Query Scopes` · `Dynamic Filtering` · `Sorting` · `Pagination`

Build a search endpoint for posts that supports keyword search (title + body), filtering by status, author, and date range, sorting by multiple fields, and paginated results. The endpoint must be safe against SQL injection via sort field whitelisting.

```bash
git checkout problem/advanced-search
php artisan test --filter=PostSearchFilterTest
```

---

### 12. Idempotent Order Creation
**Branch:** `problem/idempotent-orders`
**Difficulty:** Hard
**Time:** 60–90 minutes
**Skills:** `Idempotency` · `API Design` · `Distributed Systems`

The order creation endpoint creates duplicate orders when clients retry failed requests. Implement idempotency key support: when a client sends an `Idempotency-Key` header, the server should return the existing order instead of creating a new one. Without the header, normal creation proceeds.

```bash
git checkout problem/idempotent-orders
php artisan test --filter=IdempotentOrderTest
```
