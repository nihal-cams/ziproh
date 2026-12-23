<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;

class SitemapObserver
{
    private bool $pending = false;

    public function saved(Model $record): void
    {
        if ($record->wasRecentlyCreated || $record->wasChanged()) {
            $this->schedule($record);
        }
    }

    public function deleted(Model $record): void
    {
        $this->schedule($record);
    }

    private function schedule(Model $record): void
    {
        $record->getConnection()->afterCommit(function () {
            // A page and its SEO can both change in the same CMS operation.
            $this->pending = true;
        });
    }

    public function generateIfPending(): void
    {
        if ($this->pending) {
            $this->pending = false;
            rescue(fn () => Artisan::call('sitemap:generate'));
        }
    }
}
