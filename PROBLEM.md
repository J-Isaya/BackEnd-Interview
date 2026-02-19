# Problem: Secure File Upload Endpoint

## Context

The file upload endpoint has critical security vulnerabilities:

1. **No file type restriction** — Users can upload any file, including `.exe`, `.php`, and `.sh` files
2. **No file size limit** — Users can upload files of any size, potentially filling up disk space
3. **Wrong storage path** — Files are stored in `files/` instead of the expected `uploads/` directory

## Your Task

Fix the `FileUploadRequest` and `FileUploadController` to:

1. **Restrict file types** to only safe formats: `jpg`, `jpeg`, `png`, `gif`, `pdf`, `doc`, `docx`, `txt`, `csv`
2. **Enforce a maximum file size** of 10MB (10240 KB)
3. **Store files in the `uploads/` directory** (not `files/`)
4. **Add descriptive error messages** for validation failures

## Files You'll Need to Modify

- `app/Http/Requests/FileUploadRequest.php`
- `app/Http/Controllers/Api/FileUploadController.php`

## Run Tests

```bash
php artisan test --filter=FileUploadTest
```

## Hints

- Use the `mimes` validation rule to restrict file types: `mimes:jpg,jpeg,png,...`
- Use the `max` validation rule for file size (in kilobytes): `max:10240`
- The `messages()` method on a Form Request lets you customize error messages
- Check the `store()` method's first argument for the storage directory
