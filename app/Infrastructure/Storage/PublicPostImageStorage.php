<?php

namespace App\Infrastructure\Storage;

use App\Application\Contracts\PostImageStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class PublicPostImageStorage implements PostImageStorage
{
    public function store(UploadedFile $image): string
    {
        $source = $image->getPathname();
        $output = tempnam(sys_get_temp_dir(), 'post-image-');

        try {
            if (in_array($image->guessExtension(), ['heic', 'heif'], true)) {
                if ($output === false) {
                    throw new RuntimeException('Could not create a temporary image.');
                }
                $this->convertHeif($source, $output, false);
                $path = Storage::disk('public')->putFileAs('posts', $output, Str::uuid().'.webp');
                if ($path === false) {
                    throw new RuntimeException('Could not save the converted photo.');
                }

                return $path;
            }

            $info = getimagesize($source);
            if ($info && $output !== false && $info[0] * $info[1] <= 50000000) {
                $command = match ($info[2]) {
                    IMAGETYPE_JPEG => ['jpegtran', '-copy', 'all', '-optimize', '-outfile', $output, $source],
                    IMAGETYPE_PNG, IMAGETYPE_BMP => ['optipng', '-quiet', '-o1', '-clobber', '-out', $output, $source],
                    IMAGETYPE_GIF => ['gifsicle', '--conserve-memory', '-O1', '-o', $output, $source],
                    default => null,
                };

                if ($command && $this->optimize($command)) {
                    clearstatcache(true, $output);
                    if (filesize($output) > 0 && filesize($output) < $image->getSize()) {
                        $extension = $info[2] === IMAGETYPE_BMP ? 'png' : image_type_to_extension($info[2], false);
                        $path = Storage::disk('public')->putFileAs('posts', $output, Str::uuid().'.'.$extension);
                        if ($path === false) {
                            throw new RuntimeException('Could not save the optimized image.');
                        }

                        return $path;
                    }
                }
            }

            $path = $image->store('posts', 'public');
            if ($path === false) {
                throw new RuntimeException('Could not save the post image.');
            }

            return $path;
        } finally {
            if ($output !== false && is_file($output)) {
                unlink($output);
            }
        }
    }

    public function heifPreview(UploadedFile $image): string
    {
        $output = tempnam(sys_get_temp_dir(), 'photo-preview-');
        if ($output === false) {
            throw new RuntimeException('Could not create a temporary preview.');
        }

        try {
            $this->convertHeif($image->getPathname(), $output, true);
            return file_get_contents($output);
        } finally {
            unlink($output);
        }
    }

    private function convertHeif(string $source, string $output, bool $preview): void
    {
        $command = [
            'magick', '-limit', 'thread', '2', '-limit', 'memory', '256MiB',
            '-limit', 'map', '256MiB', '-limit', 'disk', '512MiB',
            'heic:'.$source.'[0]', '-auto-orient', '-colorspace', 'sRGB',
        ];
        if ($preview) {
            array_push($command, '-thumbnail', '1000x1000>', '-strip', '-quality', '85', 'webp:'.$output);
        } else {
            array_push($command, '-strip', '-define', 'webp:lossless=true', '-quality', '35', 'webp:'.$output);
        }

        $process = new Process($command);
        $process->setTimeout(45);
        try {
            $process->mustRun();
        } catch (\Symfony\Component\Process\Exception\ExceptionInterface $error) {
            report($error);
            throw \Illuminate\Validation\ValidationException::withMessages([
                'image' => 'This HEIC photo could not be opened. Try exporting it as JPEG.',
            ]);
        }
    }

    private function optimize(array $command): bool
    {
        $process = new Process($command);
        $process->disableOutput();
        $process->setTimeout(15);

        try {
            return $process->run() === 0;
        } catch (ProcessTimedOutException) {
            return false;
        }
    }

    public function delete(string $path): void
    {
        Storage::disk('public')->delete($path);
    }
}
