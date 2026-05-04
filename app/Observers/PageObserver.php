<?php

namespace App\Observers;

use App\Models\Page;
use App\Models\PageRevision;
use Filament\Facades\Filament;

class PageObserver
{
    /**
     * Handle the Page "created" event.
     */
    public function created(Page $page): void
    {
        //
    }

    /**
     * Handle the Page "updated" event.
     */
    public function updated(Page $page): void
    {
        PageRevision::create([
            'page_id' => $page->id,
            'data' => $page->getOriginal(),
            'created_by' => Filament::auth()->id(),
        ]);
    }

    /**
     * Handle the Page "deleted" event.
     */
    public function deleted(Page $page): void
    {
        //
    }

    /**
     * Handle the Page "restored" event.
     */
    public function restored(Page $page): void
    {
        //
    }

    /**
     * Handle the Page "force deleted" event.
     */
    public function forceDeleted(Page $page): void
    {
        //
    }
}
