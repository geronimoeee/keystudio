<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Tests read the pages, not the styling, so they run without npm run build.
        $this->withoutVite();
    }

    /** The starred fields of the upload form. */
    protected function workFields(): array
    {
        $image = fn (string $name) => UploadedFile::fake()->image($name);

        return ['youtube_url' => 'dQw4w9WgXcQ', 'demo_url' => 'https://example.com/demo',
            'thumbnail' => $image('t.jpg'), 'logo' => $image('l.png'), 'screenshots' => [$image('s.jpg')]];
    }
}
