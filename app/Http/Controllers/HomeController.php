<?php

namespace App\Http\Controllers;

use App\Models\Vocabulary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $dailyWords = Vocabulary::query()
            ->inRandomOrder()
            ->limit(10)
            ->get(['hanzi', 'pinyin', 'meaning', 'hsk_level']);
        $topics = DB::table('lessons')
            ->where('is_published', true)
            ->distinct()
            ->orderBy('topic')
            ->limit(4)
            ->pluck('topic');
        $featuredLessons = $topics->mapWithKeys(function (string $topic) {
            $lessons = DB::table('lessons')
                ->where('is_published', true)
                ->where('topic', $topic)
                ->orderBy('order_index')
                ->orderBy('title')
                ->limit(3)
                ->get(['id', 'title', 'topic', 'hsk_level', 'description']);

            return [$topic => $lessons];
        });

        return view('pages/main', [
            'dailyWords' => $dailyWords,
            'featuredLessons' => $featuredLessons,
        ]);
    }
}
