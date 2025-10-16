<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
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
        $all_categories = Category::where('status','0')->get();

        $latest_posts = Post::where('status','0')
            ->orderBy('created_at','desc')
            ->get()
            ->take(15);

        return view('frontend.index',compact('all_categories','latest_posts'));
    }
}
