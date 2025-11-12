<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $now = Carbon::now(); // التاريخ الحالي
        $posts = Post::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->latest()
            ->get(); // عدد المدونات لكل صفحة
        return view('home', compact('posts'));
    }
}
