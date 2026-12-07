<?php

namespace App\Http\Controllers;

use App\Models\Entry;

class EntryController extends Controller
{
    public function index(?string $type = null)
    {
        $query = Entry::query();
        if ($type) {
            $query->where('type', $type);
        }
        if ($type === 'event') {
            $query->whereDate('published_at', '>=', now());
        }
        $entries = $query->orderByDesc('published_at')->orderByDesc('created_at')->paginate(12);

        return view('frontend.case_list', compact('entries', 'type'));
    }

    public function events()
    {
        return $this->index('event');
    }

    public function cases()
    {
        return $this->index('case');
    }

    public function articles()
    {
        $entries = Entry::where('type', 'article')
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get();
        $type = 'article';

        return view('frontend.case_list', compact('entries', 'type'));
    }

    public function show(string $slug)
    {
        $entry = Entry::where('slug', $slug)->firstOrFail();

        $route = match ($entry->type) {
            'article' => 'articles.show',
            'event' => 'events.show',
            'case' => 'cases.show',
            default => abort(404),
        };

        return redirect()->route($route, $entry->slug, 301);
    }

    public function showEvent(string $slug)
    {
        $entry = Entry::where('slug', $slug)->where('type', 'event')->firstOrFail();

        return view('frontend.case_page', compact('entry'));
    }

    public function showCase(string $slug)
    {
        $entry = Entry::where('slug', $slug)->where('type', 'case')->firstOrFail();

        return view('frontend.case_page', compact('entry'));
    }

    public function showArticle(string $slug)
    {
        $entry = Entry::where('slug', $slug)->where('type', 'article')->firstOrFail();

        return view('frontend.case_page', compact('entry'));
    }
}
