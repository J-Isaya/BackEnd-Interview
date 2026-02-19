# Available Challenges

## 1. Update User Profile API
**Branch:** `problem/user-profile-update`
**Difficulty:** Easy
**Focus:** Validation, Form Requests, JSON Response Structure
**Estimated Time:** 30–45 minutes

The user profile update endpoint is missing proper validation and returns an incorrect response structure. Fix the `UpdateProfileRequest` and `UserProfileController` so that all profile tests pass.

---

## 2. Add Login Rate Limiting
**Branch:** `problem/add-rate-limiter`
**Difficulty:** Easy–Medium
**Focus:** Rate Limiting, Security, Authentication Logic
**Estimated Time:** 30–45 minutes

The login endpoint has no protection against brute-force attacks. Implement rate limiting in the `AuthController` so that after 5 failed attempts, the user is temporarily locked out.

---

## 3. Fix N+1 Query in Orders Endpoint
**Branch:** `problem/fix-n-plus-one`
**Difficulty:** Medium
**Focus:** Eloquent Relationships, Eager Loading, Performance
**Estimated Time:** 45–60 minutes

The orders API endpoint loads related data inefficiently, causing N+1 query issues. Fix the `OrderController` to use eager loading. The tests verify that the query count stays within acceptable limits.

---

## 4. Implement Soft Deletes + Restore
**Branch:** `problem/implement-soft-deletes`
**Difficulty:** Medium
**Focus:** SoftDeletes Trait, Restore Endpoint, Query Scoping
**Estimated Time:** 45–60 minutes

The posts feature needs soft delete support. Deleted posts should not appear in listings, and there should be a way to restore them. Implement the `SoftDeletes` trait, restore endpoint, and trashed listing.

---

## 5. Secure File Upload Endpoint
**Branch:** `problem/secure-file-upload`
**Difficulty:** Medium
**Focus:** File Validation, Storage, Security
**Estimated Time:** 45–60 minutes

The file upload endpoint accepts any file type with no size limits — a security disaster. Add proper validation to restrict file types, enforce size limits, and store files in the correct directory.
