<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'        => User::where('role', 'user')->count(),
            'destinations' => Destination::count(),
            'articles'     => Article::count(),
            'galleries'    => Gallery::count(),
            'unread'       => Message::where('is_read', false)->count(),
        ];

        // Grafik 1: user per angkatan (2 digit awal NPM)
        $angkatan = User::where('role', 'user')
            ->selectRaw('SUBSTRING(npm, 1, 2) as kode, COUNT(*) as total')
            ->groupByRaw('SUBSTRING(npm, 1, 2)')
            ->orderByRaw('SUBSTRING(npm, 1, 2)')
            ->get();

        // Grafik 2 dan 3: artikel dan destinasi per kategori
        $categories = Category::withCount(['articles', 'destinations'])->orderBy('name')->get();

        // Grafik 4: foto galeri 6 bulan terakhir
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());

        $charts = [
            'angkatan' => [
                'labels' => $angkatan->map(fn ($r) => 'Angkatan 20' . $r->kode)->values(),
                'data'   => $angkatan->pluck('total')->values(),
            ],
            'articles' => [
                'labels' => $categories->pluck('name'),
                'data'   => $categories->pluck('articles_count'),
            ],
            'destinations' => [
                'labels' => $categories->pluck('name'),
                'data'   => $categories->pluck('destinations_count'),
            ],
            'galleries' => [
                'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->values(),
                'data'   => $months->map(fn ($m) => Gallery::whereYear('created_at', $m->year)
                                ->whereMonth('created_at', $m->month)->count())->values(),
            ],
        ];

        return view('admin.dashboard', [
            'stats'          => $stats,
            'charts'         => $charts,
            'latestUsers'    => User::where('role', 'user')->latest()->take(5)->get(),
            'latestMessages' => Message::latest()->take(5)->get(),
            'topArticles'    => Article::with('user')->orderByDesc('views')->take(5)->get(),
        ]);
    }
}