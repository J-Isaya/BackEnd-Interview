# Problem: Implement Soft Deletes + Restore

## Context

The posts feature currently uses hard deletes — when a post is deleted, it's permanently removed from the database. The product team wants to add "trash" functionality: deleted posts should be recoverable.

The database migration already includes a `deleted_at` column (via `$table->softDeletes()`), but the application code doesn't use it.

## Your Task

1. **Add the `SoftDeletes` trait** to the `Post` model
2. **Update the `destroy` method** in `PostController` to soft-delete instead of force-delete
3. **Add a `restore` method** to `PostController` that restores a soft-deleted post by ID
4. **Add a `trashed` method** to `PostController` that lists only soft-deleted posts
5. **Register the new routes** in `routes/api.php`:
   - `GET /api/posts/trashed/list` → `PostController@trashed`
   - `POST /api/posts/{id}/restore` → `PostController@restore`

## Expected Behavior

- `GET /api/posts` returns only non-deleted posts
- `DELETE /api/posts/{id}` soft-deletes the post (sets `deleted_at`)
- `GET /api/posts/{id}` returns 404 for soft-deleted posts
- `POST /api/posts/{id}/restore` restores a soft-deleted post
- `GET /api/posts/trashed/list` returns only soft-deleted posts
- Restoring a non-deleted post returns 404

## Files You'll Need to Modify

- `app/Models/Post.php`
- `app/Http/Controllers/Api/PostController.php`
- `routes/api.php`

## Run Tests

```bash
php artisan test --filter=SoftDeletePostTest
```

## Hints

- The `SoftDeletes` trait is in `Illuminate\Database\Eloquent\SoftDeletes`
- Use `Post::onlyTrashed()` to query only soft-deleted records
- Use `$post->restore()` to restore a soft-deleted model
- Use `findOrFail()` on the `onlyTrashed()` scope to find trashed posts by ID
- Make sure the trashed route is registered **before** the `{post}` wildcard route
