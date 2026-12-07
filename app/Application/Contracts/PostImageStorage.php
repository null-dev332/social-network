<?php

namespace App\Application\Contracts;

use Illuminate\Http\UploadedFile;

interface PostImageStorage
{
    public function store(UploadedFile $image): string;

    public function heifPreview(UploadedFile $image): string;

    public function delete(string $path): void;
}
