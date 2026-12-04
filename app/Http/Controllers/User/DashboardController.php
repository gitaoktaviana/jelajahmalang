<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('user.dashboard', [
            'user'           => $user,
            'galleryCount'   => $user->galleries()->count(),
            'articleCount'   => $user->articles()->count(),
            'totalViews'     => $user->articles()->sum('views'),
            'latestArticles' => $user->articles()->with('category')->latest()->take(5)->get(),
        ]);
    }
}