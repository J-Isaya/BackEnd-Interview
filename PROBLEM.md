# Problem: Build Polymorphic Comments

## Context

The app has a basic comment system, but it's hardcoded to only work with posts. The `Comment` model uses a direct `belongsTo` relationship to `Post`, and the `CommentController` ignores the resource type parameter entirely. Products can't have comments at all.

## Your Task

Refactor the comment system to use Laravel's polymorphic relationships:

- The `Comment` model should use `morphTo()` instead of `belongsTo(Post::class)`
- The `Post` model should use `morphMany(Comment::class, 'commentable')` instead of `hasMany`
- The `Product` model should also have a `morphMany` comments relationship
- The `CommentController` should resolve the commentable model based on the `{type}` route parameter (`posts` or `products`)
- Comments created on a post must have `commentable_type` set to `App\Models\Post`
- Comments created on a product must have `commentable_type` set to `App\Models\Product`

## Files You'll Need to Modify

- `app/Models/Comment.php`
- `app/Models/Post.php`
- `app/Models/Product.php`
- `app/Http/Controllers/Api/CommentController.php`

## Run Tests

```bash
php artisan test --filter=PolymorphicCommentTest
```

## Hints

- `morphTo()` replaces `belongsTo()` on the child model
- `morphMany(Comment::class, 'commentable')` replaces `hasMany()` on the parent models
- Use a `match` statement on the `$type` parameter to resolve `'posts'` -> `Post::find($id)`, `'products'` -> `Product::find($id)`
- The `commentable_type` and `commentable_id` columns are already in the migration
