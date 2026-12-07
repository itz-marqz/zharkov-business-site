<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\VideoController;
use App\Models\Entry;
use App\Models\Page;
use App\Models\Review;
use Illuminate\Support\Facades\Route;

// Language switcher
Route::get('/lang/{locale}', function (string $locale) {
    $supported = ['uk', 'ru', 'en'];
    if (in_array($locale, $supported, true)) {
        session(['locale' => $locale]);
        cookie()->queue(cookie()->forever('locale', $locale));
    }

    return redirect()->back()->withHeaders([
        'Vary' => 'Cookie',
    ]);
})->where('locale', 'uk|ru|en')->name('lang.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/sitemap.xml', function () {
    $urls = collect([
        route('home'),
        route('articles.index'),
        route('events.index'),
        route('cases.index'),
        route('reviews.index'),
        route('video.index'),
        route('contacts'),
        url('corporate-trainings'),
        url('open-trainings'),
        url('coaching'),
        url('counseling'),
        url('about-me'),
    ])->map(fn (string $loc): array => ['loc' => $loc, 'lastmod' => null]);

    $pages = Page::query()
        ->where('is_active', true)
        ->get(['slug', 'updated_at'])
        ->map(fn (Page $page): array => [
            'loc' => route('pages.show', $page->slug),
            'lastmod' => $page->updated_at,
        ]);

    $entries = Entry::query()
        ->whereIn('type', ['article', 'case', 'event'])
        ->whereNotNull('published_at')
        ->get(['type', 'slug', 'updated_at', 'published_at'])
        ->map(fn (Entry $entry): array => [
            'loc' => match ($entry->type) {
                'article' => route('articles.show', $entry->slug),
                'event' => route('events.show', $entry->slug),
                default => route('cases.show', $entry->slug),
            },
            'lastmod' => $entry->updated_at ?? $entry->published_at,
        ]);

    $urls = $urls->concat($pages)->concat($entries)->unique('loc')->values();

    return response()->view('sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/entries', fn () => redirect()->route('articles.index', status: 301))->name('entries.index');
Route::get('/entries/{slug}', [EntryController::class, 'show'])->name('entries.show');

Route::get('/events', [EntryController::class, 'events'])->name('events.index');
Route::get('/cases', [EntryController::class, 'cases'])->name('cases.index');
Route::get('/articles', [EntryController::class, 'articles'])->name('articles.index');
Route::get('/reviews', function () {
    $reviews = Review::where('is_published', true)->latest()->paginate(12);

    return view('frontend.reviews', compact('reviews'));
})->name('reviews.index');
Route::get('/events/{slug}', [EntryController::class, 'showEvent'])->name('events.show');
Route::get('/cases/{slug}', [EntryController::class, 'showCase'])->name('cases.show');
Route::get('/articles/{slug}', [EntryController::class, 'showArticle'])->name('articles.show');
Route::get('/video', [VideoController::class, 'index'])->name('video.index');
Route::get('/contacts', [ContactController::class, 'show'])->name('contacts');

Route::post('/feedback', [FeedbackController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('feedback.store');

Route::redirect('/business-coaching', '/about-me', 301);
Route::redirect('/poleznoe', '/articles', 301);

Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '^(?!admin|livewire|filament).*$')
    ->name('pages.show');
