<?php

namespace Tests\Feature;

use App\Domain\Models\Post;
use App\Domain\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class PostPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_jpeg_optimization_preserves_decoded_pixels(): void
    {
        $finder = new ExecutableFinder;
        if (! $finder->find('jpegtran') || ! $finder->find('djpeg')) {
            $this->markTestSkipped('JPEG tools are included in the project Docker image.');
        }

        $disk = Storage::fake('public');
        $source = database_path('seeders/photos/books.jpg');
        $jpeg = (new Process(['jpegtran', '-copy', 'all', $source]))->mustRun()->getOutput();
        $image = UploadedFile::fake()->createWithContent('books.jpg', $jpeg);

        $this->actingAs(User::factory()->create())
            ->post(route('posts.store'), ['content' => 'Books', 'image' => $image])
            ->assertSessionHasNoErrors();

        $path = $disk->path(Post::sole()->image);
        $this->assertLessThan(strlen($jpeg), filesize($path));
        $decode = fn (string $file) => (new Process(['djpeg', $file]))->mustRun()->getOutput();
        $this->assertSame(hash('sha256', $decode($source)), hash('sha256', $decode($path)));
    }
}
