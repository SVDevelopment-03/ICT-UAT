<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewResponse;
use App\Helpers\Seo;

// Module Controllers
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CareerController;
use App\Models\Event;
use App\Models\News;

class PageController extends Controller
{
    /**
     * Home page
     */
    public function home(): ViewResponse
    {
        $page = Page::where('slug', 'home')->firstOrFail();

        Seo::set($page);

        $event = Event::where('status', 'published')
            ->whereHas('approval', fn($q) => $q->where('status', 'approved'))
            ->latest('published_at')
            ->take(3)
            ->get();

        $news = News::where('status', 'published')
            ->whereHas('approval', fn($q) => $q->where('status', 'approved'))
            ->latest('published_at')
            ->take(3)
            ->get();


        return view('pages.home', compact('page', 'event', 'news'));
    }

    /**
     * CMS Page or Module Index Page
     * Example: /properties
     */
    public function page(string $slug): ViewResponse
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // ✅ SEO SET FOR PAGE / INDEX
        Seo::set($page);

        $template = $page->template;

        /**
         * MODULE TEMPLATE (property, event, etc.)
         * pages/property/index.blade.php
         */
        if (View::exists("pages.$template.index")) {
            return view("pages.$template.index", [
                'page' => $page,
            ]);
        }

        /**
         * NORMAL CMS TEMPLATE
         * pages/about.blade.php
         */
        if (View::exists("pages.$template")) {
            return view("pages.$template", [
                'page' => $page,
            ]);
        }

        abort(404);
    }

    /**
     * Module detail page
     * Example: /properties/al-bateen-terrace
     */
    public function moduleShow(string $slug, string $item)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $template = $page->template;

        /**
         * 🔥 IMPORTANT:
         * We DO NOT override module SEO
         * Each module controller handles its own SEO
         */

        if ($template === 'properties') {
            return app(PropertyController::class)->show($item);
        }

        if ($template === 'events') {
            return app(EventController::class)->show($item);
        }

        if ($template === 'news') {
            return app(NewsController::class)->show($item);
        }

        if ($template === 'careers') {
            return app(CareerController::class)->show($item);
        }

        /**
         * Fallback (if you later add other modules)
         */
        if (View::exists("pages.$template.show")) {

            // ✅ OPTIONAL: fallback SEO (only if no module controller)
            Seo::set($page);

            return view("pages.$template.show", [
                'page' => $page,
                'slug' => $item,
            ]);
        }

        abort(404);
    }
}
