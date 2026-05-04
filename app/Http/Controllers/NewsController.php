<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with(['category', 'approval'])
            ->where('status', 'published')
            ->whereHas('approval', function ($q) {
                $q->where('status', 'approved');
            })
            ->latest('published_at')
            ->get();


        $years = $news->pluck('published_at')
            ->filter()
            ->map(fn($date) => optional($date)->format('Y'))
            ->filter()
            ->unique()
            ->values();


        $categories = $news->pluck('category')
            ->filter()
            ->unique('id')
            ->values();

        return view('pages.news.index', compact('news', 'years', 'categories'));
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->where('status', 'published')
            ->whereHas('approval', function ($q) {
                $q->where('status', 'approved');
            })
            ->firstOrFail();



        $relatedNews = \App\Models\News::where('id', '!=', $news->id)
            ->whereHas('approval', function ($q) {
                $q->where('status', 'approved');
            })
            ->latest()
            ->take(2)
            ->get();
        return view('pages.news.show', compact('news', 'relatedNews'));
    }
}
