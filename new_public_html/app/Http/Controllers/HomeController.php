<?php

namespace App\Http\Controllers;

use App\Models\ContentBlock;
use App\Models\Entry;
use App\Models\Review;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        // Выводим только будущие мероприятия, сортируем по дате проведения
        $events = Entry::where('type', 'event')
            ->where('on_main', true)
            ->whereDate('published_at', '>=', now())
            ->orderBy('published_at', 'asc')
            ->take(3)
            ->get();

        $cases = Entry::where('type', 'case')->where('on_main', true)->latest()->get();
        $articles = Entry::where('type', 'article')->where('on_main', true)->latest('published_at')->take(3)->get();
        $reviews = Review::where('is_published', true)->latest()->take(6)->get();
        $other_blocks = ContentBlock::all();

        return view('frontend.home', compact('sliders', 'events', 'cases', 'articles', 'reviews', 'other_blocks'));
    }
}
