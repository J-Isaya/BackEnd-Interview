<?php

namespace Tests\Feature;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_user_can_upload_a_valid_file(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->image('photo.jpg', 100, 100);

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'original_name',
                    'path',
                    'mime_type',
                    'size',
                ],
            ])
            ->assertJsonPath('message', 'File uploaded successfully')
            ->assertJsonPath('data.original_name', 'photo.jpg');

        $this->assertDatabaseHas('uploads', [
            'user_id' => $user->id,
            'original_name' => 'photo.jpg',
        ]);

        Storage::disk('local')->assertExists($response->json('data.path'));
    }

    public function test_user_can_upload_a_pdf_file(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('document.pdf', 1024, 'application/pdf');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.original_name', 'document.pdf');
    }

    public function test_user_can_upload_a_text_file(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('notes.txt', 100, 'text/plain');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertCreated();
    }

    public function test_user_cannot_upload_executable_file(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }

    public function test_user_cannot_upload_php_file(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('shell.php', 100, 'application/x-php');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }

    public function test_user_cannot_upload_file_larger_than_10mb(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('huge.jpg', 11000, 'image/jpeg');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }

    public function test_upload_requires_a_file(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/uploads', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }

    public function test_file_is_stored_in_uploads_directory(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->image('photo.png');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertCreated();

        $path = $response->json('data.path');
        $this->assertStringStartsWith('uploads/', $path);

        Storage::disk('local')->assertExists($path);
    }

    public function test_user_can_list_their_uploads(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        Upload::factory()->count(3)->create(['user_id' => $user->id]);
        Upload::factory()->count(2)->create();

        $response = $this->getJson('/api/uploads');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_user_can_delete_their_upload(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        Storage::disk('local')->put('uploads/test-file.jpg', 'content');

        $upload = Upload::factory()->create([
            'user_id' => $user->id,
            'path' => 'uploads/test-file.jpg',
        ]);

        $response = $this->deleteJson("/api/uploads/{$upload->id}");

        $response->assertOk()
            ->assertJson(['message' => 'File deleted successfully']);

        $this->assertDatabaseMissing('uploads', ['id' => $upload->id]);
        Storage::disk('local')->assertMissing('uploads/test-file.jpg');
    }

    public function test_unauthenticated_user_cannot_upload(): void
    {
        $file = UploadedFile::fake()->image('photo.jpg');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertUnauthorized();
    }

    public function test_user_cannot_upload_shell_script(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('script.sh', 100, 'application/x-sh');

        $response = $this->postJson('/api/uploads', [
            'file' => $file,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }
}
