<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // CMS feature tests can trigger regeneration while exercising real admin saves.
        $path = sys_get_temp_dir().'/ziproh-test-sitemap-'.getmypid().'.xml';
        config(['sitemap.output_path' => $path]);
        $this->beforeApplicationDestroyed(static function () use ($path) {
            if (is_file($path)) {
                unlink($path);
            }
        });
    }
}
